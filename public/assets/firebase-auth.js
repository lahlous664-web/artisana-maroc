// Firebase Authentication — Artisana Maroc (init only, forms submit to Laravel OTP flow)
(function () {
  "use strict";
  if (typeof firebase === "undefined") return;
  const firebaseConfig = {
    apiKey: "AIzaSyCL9lnE6ECXDiqcI0Fy2EKM1_lpqozv3hs",
    authDomain: "artisana-maroc-a30ec.firebaseapp.com",
    projectId: "artisana-maroc-a30ec",
    storageBucket: "artisana-maroc-a30ec.firebasestorage.app",
    messagingSenderId: "263846709913",
    appId: "1:263846709913:web:9669cb080bc3373e800608",
    measurementId: "G-7D23B4S78X"
  };
  firebase.initializeApp(firebaseConfig);
  window.firebaseAuth = firebase.auth();
})();
