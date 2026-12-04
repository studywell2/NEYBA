
import { initializeApp, getApps, getApp } from 'firebase/app';

import {
    getMessaging,
    getToken,
    onMessage
} from 'firebase/messaging';

/*
|--------------------------------------------------------------------------
| FIREBASE CONFIGURATION
|--------------------------------------------------------------------------
*/

const firebaseConfig = {
    apiKey: import.meta.env.VITE_FIREBASE_API_KEY,
    authDomain: import.meta.env.VITE_FIREBASE_AUTH_DOMAIN,
    projectId: import.meta.env.VITE_FIREBASE_PROJECT_ID,
    storageBucket: import.meta.env.VITE_FIREBASE_STORAGE_BUCKET,
    messagingSenderId: import.meta.env.VITE_FIREBASE_MESSAGING_SENDER_ID,
    appId: import.meta.env.VITE_FIREBASE_APP_ID,
};

const vapidKey = import.meta.env.VITE_FIREBASE_VAPID_KEY;

let messaging = null;
let initializationPromise = null;
let serviceWorkerRegistration = null;

/*
|--------------------------------------------------------------------------
| INITIALIZE FIREBASE MESSAGING
|--------------------------------------------------------------------------
*/

export function initializeFirebaseMessaging() {
    if (messaging && serviceWorkerRegistration) {
        return Promise.resolve({
            messaging,
            registration: serviceWorkerRegistration
        });
    }

    if (initializationPromise) {
        return initializationPromise;
    }

    initializationPromise = (async () => {
        if (
            !('serviceWorker' in navigator) ||
            !('Notification' in window)
        ) {
            console.warn(
                'Browser push notifications are not supported.'
            );

            return null;
        }

        if (Notification.permission === 'denied') {
            console.warn(
                'Notification permission has been denied.'
            );

            return null;
        }

        // Reuse an existing Firebase app where possible.
        const firebaseApp = getApps().length
            ? getApp()
            : initializeApp(firebaseConfig);

        messaging = getMessaging(firebaseApp);

        // Register the Firebase service worker.
        serviceWorkerRegistration =
            await navigator.serviceWorker.register(
                '/firebase-messaging-sw.js'
            );

        console.log('Firebase Messaging initialized successfully.');

        return {
            messaging,
            registration: serviceWorkerRegistration
        };

    })().catch(error => {
        console.error(
            'Firebase initialization error:',
            error
        );

        messaging = null;
        serviceWorkerRegistration = null;
        initializationPromise = null;

        throw error;
    });

    return initializationPromise;
}

/*
|--------------------------------------------------------------------------
| REQUEST NOTIFICATION PERMISSION AND GENERATE DEVICE TOKEN
|--------------------------------------------------------------------------
*/

export async function requestFirebaseNotificationPermission() {
    if (!messaging) {
        console.error(
            'Firebase has not been initialized.'
        );

        return null;
    }

    if (!('Notification' in window)) {
        return null;
    }

    if (!vapidKey) {
        console.error(
            'Firebase VAPID key is missing.'
        );

        return null;
    }

    // Request permission directly from the user's click.
    const permissionPromise = Notification.requestPermission();

    const permission = await permissionPromise;

    if (permission !== 'granted') {
        console.warn(
            'Notification permission was not granted.'
        );

        return null;
    }

    try {
        const registration =
            serviceWorkerRegistration ||
            await navigator.serviceWorker.ready;

        const token = await getToken(messaging, {
            vapidKey,
            serviceWorkerRegistration: registration
        });

        if (!token) {
            console.warn(
                'Firebase could not generate a device token.'
            );

            return null;
        }

        console.log(
            'Firebase device token generated successfully.'
        );

        return token;

    } catch (error) {
        console.error(
            'Firebase token generation failed:',
            error
        );

        return null;
    }
}

/*
|--------------------------------------------------------------------------
| LISTEN FOR FOREGROUND FIREBASE MESSAGES
|--------------------------------------------------------------------------
*/

export function listenForFirebaseMessages(callback) {
    if (!messaging) {
        console.warn(
            'Firebase Messaging is not initialized.'
        );

        return null;
    }

    if (typeof callback !== 'function') {
        console.error(
            'A valid Firebase message callback is required.'
        );

        return null;
    }

    return onMessage(messaging, payload => {
        console.log(
            'Foreground Firebase message received:',
            payload
        );

        callback(payload);
    });
}
