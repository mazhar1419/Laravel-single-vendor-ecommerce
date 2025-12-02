self.addEventListener('push', function(event) {
    const data = event.data.json();
    const options = {
        body: data.body,
        icon: data.icon,
        image: data.image,
        badge: data.badge,
        data: data.data
    };
    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});
