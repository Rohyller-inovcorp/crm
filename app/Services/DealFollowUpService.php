<?php

namespace App\Services;

use App\Models\Deal;
use App\Models\DealFollowUp;
use App\Models\DealFollowUpEmail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\FollowUpMail;

class DealFollowUpService
{
    public function start(Deal $deal, ?User $actor = null): DealFollowUp
    {
        $followUp = DealFollowUp::firstOrNew(['deal_id' => $deal->id]);
        $followUp->active = true;
        $followUp->stopped_at = null;
        $followUp->stopped_reason = null;
        $followUp->responded_at = null;
        $followUp->canceled_by = null;

        if (!$followUp->next_send_at || $followUp->next_send_at->isPast()) {
            $followUp->next_send_at = $this->nextWorkingTime(now()->addDays(2));
        }

        $followUp->save();
        return $followUp;
    }

    public function stop(Deal $deal, string $reason, ?User $actor = null): void
    {
        $followUp = $deal->followUp;
        if (!$followUp) {
            return;
        }

        $followUp->active = false;
        $followUp->stopped_reason = $reason;
        $followUp->stopped_at = now();

        if ($reason === 'responded') {
            $followUp->responded_at = now();
        }

        if ($actor) {
            $followUp->canceled_by = $actor->id;
        }

        $followUp->save();
    }

    public function sendDueFollowUps(): void
    {
        DealFollowUp::where('active', true)
            ->whereNotNull('next_send_at')
            ->where('next_send_at', '<=', now())
            ->with(['deal.person', 'deal.entity', 'deal.owner'])
            ->chunk(200, function ($followUps) {
                foreach ($followUps as $followUp) {
                    $deal = $followUp->deal;
                    if (!$deal) {
                        continue;
                    }
                    if ($deal->stage !== 'follow_up') {
                        $this->stop($deal, 'stage_changed');
                        continue;
                    }

                    $email = $deal->person?->email ?: $deal->entity?->email;
                    if (!$email) {
                        $this->stop($deal, 'no_email');
                        continue;
                    }

                    [$subject, $body, $templateKey] = $this->pickTemplate($deal, $followUp->last_template_key);

                    Mail::to($email)->send(new FollowUpMail($subject, $body));

                    DealFollowUpEmail::create([
                        'deal_follow_up_id' => $followUp->id,
                        'to' => $email,
                        'subject' => $subject,
                        'body' => $body,
                        'template_key' => $templateKey,
                        'sent_at' => now(),
                    ]);

                    app(ActivityLogService::class)->record(
                        $deal,
                        'follow_up_sent',
                        "Follow up enviado para {$email}",
                        ['template' => $templateKey]
                    );

                    $followUp->last_sent_at = now();
                    $followUp->last_template_key = $templateKey;
                    $followUp->next_send_at = $this->nextWorkingTime(now()->addDays(2));
                    $followUp->save();
                }
            });
    }

    private function pickTemplate(Deal $deal, ?string $lastKey): array
    {
        $templates = $this->templates();
        $keys = array_keys($templates);
        $choices = $lastKey ? array_values(array_filter($keys, fn ($k) => $k !== $lastKey)) : $keys;
        $key = $choices[array_rand($choices)];
        $tpl = $templates[$key];

        $name = $deal->person?->name ?: $deal->entity?->name ?: 'cliente';
        $subject = str_replace(['{name}', '{deal}'], [$name, $deal->title], $tpl['subject']);
        $body = str_replace(['{name}', '{deal}'], [$name, $deal->title], $tpl['body']);

        return [$subject, $body, $key];
    }

    private function templates(): array
    {
        return [
            't1' => [
                'subject' => 'Seguimento da proposta - {deal}',
                'body' => "Olá {name},\n\nQueria apenas confirmar se teve oportunidade de ver a nossa proposta. Precisa de alguma ajuda?\n\nCumprimentos,",
            ],
            't2' => [
                'subject' => 'Alguma novidade sobre a proposta?',
                'body' => "Olá {name},\n\nTem alguma novidade sobre a proposta do negócio \"{deal}\"? Estou disponível para esclarecer qualquer dúvida.\n\nObrigado,",
            ],
            't3' => [
                'subject' => 'Posso ajudar com a proposta?',
                'body' => "Olá {name},\n\nSó para perguntar se precisa de apoio adicional relativamente à proposta enviada para \"{deal}\".\n\nCumprimentos,",
            ],
            't4' => [
                'subject' => 'Seguimento rápido',
                'body' => "Olá {name},\n\nEstou a fazer um breve seguimento da proposta de \"{deal}\". Posso ajudar em algo?\n\nObrigado,",
            ],
            't5' => [
                'subject' => 'Dúvidas sobre a proposta?',
                'body' => "Olá {name},\n\nFicamos à disposição para qualquer dúvida sobre a proposta do \"{deal}\".\n\nCumprimentos,",
            ],
            't6' => [
                'subject' => 'Ainda precisa de algo?',
                'body' => "Olá {name},\n\nQueria confirmar se ficou tudo claro relativamente à proposta do \"{deal}\". Posso ajudar em algo?\n\nObrigado,",
            ],
            't7' => [
                'subject' => 'Seguimento da proposta enviada',
                'body' => "Olá {name},\n\nSó para confirmar se recebeu a proposta do \"{deal}\" e se precisa de mais informação.\n\nCumprimentos,",
            ],
            't8' => [
                'subject' => 'Estamos disponíveis',
                'body' => "Olá {name},\n\nCaso tenha alguma questão sobre a proposta do \"{deal}\", estou disponível para ajudar.\n\nObrigado,",
            ],
            't9' => [
                'subject' => 'Alguma questão sobre a proposta?',
                'body' => "Olá {name},\n\nQueria saber se há alguma questão em aberto sobre a proposta do \"{deal}\".\n\nCumprimentos,",
            ],
            't10' => [
                'subject' => 'Seguimento automático',
                'body' => "Olá {name},\n\nEste é apenas um seguimento automático para confirmar se precisa de ajuda com a proposta do \"{deal}\".\n\nObrigado,",
            ],
        ];
    }

    private function nextWorkingTime(Carbon $base): Carbon
    {
        $dt = $base->copy()->setTimezone(config('app.timezone'));

        if ($dt->isWeekend()) {
            $dt = $dt->next(Carbon::MONDAY)->setTime(10, 0);
            return $dt;
        }

        if ($dt->hour < 9) {
            return $dt->setTime(10, 0);
        }

        if ($dt->hour >= 18) {
            $dt = $dt->addDay()->setTime(10, 0);
            if ($dt->isWeekend()) {
                $dt = $dt->next(Carbon::MONDAY)->setTime(10, 0);
            }
            return $dt;
        }

        return $dt->setTime(10, 0);
    }
}
