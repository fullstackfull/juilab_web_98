importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-auth.js');

firebase.initializeApp({
    apiKey: "AIzaSyDZ5eDICsCaYovw0wBCp0EdsJJn1e4TjOo",
    authDomain: "juvelab-329af.firebaseapp.com",
    projectId: "juvelab-329af",
    storageBucket: "juvelab-329af.firebasestorage.app",
    messagingSenderId: "336857163711",
    appId: "1:336857163711:web:347368e089056b7dbfe30a",
    measurementId: "G-YFVT1ERC5Y"
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function(payload) {
    return self.registration.showNotification(payload.data.title, {
        body: payload.data.body || '',
        icon: payload.data.icon || ''
    });
});