// Firebase Authentication — Artisana Maroc
// Compat SDK loaded via CDN in layout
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
  const auth = firebase.auth();

  const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || "";

  async function sendTokenToBackend(idToken, extra = {}) {
    const res = await fetch("/api/auth/firebase", {
      method: "POST",
      headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": csrf(), Accept: "application/json" },
      body: JSON.stringify({ id_token: idToken, ...extra }),
    });
    return res.json();
  }

  // --- Register ---
  const regForm = document.querySelector('form[action*="/register"]');
  if (regForm) {
    regForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const email = regForm.querySelector('[name="email"]').value;
      const password = regForm.querySelector('[name="password"]').value;
      const fullName = regForm.querySelector('[name="full_name"]')?.value || "";
      const city = regForm.querySelector('[name="city"]')?.value || "";
      const role = regForm.querySelector('[name="role"]')?.value || "client";
      try {
        const cred = await auth.createUserWithEmailAndPassword(email, password);
        await cred.user.sendEmailVerification();
        const idToken = await cred.user.getIdToken();
        const data = await sendTokenToBackend(idToken, { full_name: fullName, city, role });
        if (data.redirect) window.location.href = data.redirect;
        else window.location.href = "/verify-email";
      } catch (err) {
        alert(err.message);
      }
    });
  }

  // --- Login ---
  const loginForm = document.querySelector('form[action*="/login"]');
  if (loginForm) {
    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const email = loginForm.querySelector('[name="email"]').value;
      const password = loginForm.querySelector('[name="password"]').value;
      try {
        const cred = await auth.signInWithEmailAndPassword(email, password);
        if (!cred.user.emailVerified) {
          alert("Veuillez vérifier votre e-mail avant de vous connecter.");
          await auth.signOut();
          return;
        }
        const idToken = await cred.user.getIdToken();
        const data = await sendTokenToBackend(idToken);
        if (data.redirect) window.location.href = data.redirect;
        else window.location.href = "/";
      } catch (err) {
        alert(err.message);
      }
    });
  }

  // --- Forgot password ---
  const forgotLink = document.getElementById("forgot");
  if (forgotLink) {
    forgotLink.addEventListener("click", async (e) => {
      e.preventDefault();
      const emailInput = document.getElementById("email");
      const email = emailInput ? emailInput.value.trim() : "";
      if (!email) { alert("Entrez votre e-mail d'abord."); return; }
      try {
        await auth.sendPasswordResetEmail(email);
        alert("Un lien de réinitialisation a été envoyé à " + email);
      } catch (err) {
        alert(err.message);
      }
    });
  }

  // Expose auth for other scripts
  window.firebaseAuth = auth;
})();
