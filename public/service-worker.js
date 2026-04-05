self.addEventListener('push', function (event) {
  let data = {}
  try {
    data = event.data ? event.data.json() : {}
  } catch (e) {
    data = {}
  }

  const title = data.title || 'Notificação'
  const options = {
    body: data.body || 'Você tem uma nova notificação.',
    icon: data.icon || '/icon.png',
  }

  event.waitUntil(self.registration.showNotification(title, options))
})
