// ============================================================
// Artisana Maroc — Interactions front (vanilla JS, Laravel)
// ============================================================
(function () {
  "use strict";

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || "";

  // ---- Menu mobile ----
  const navToggle = $("#nav-toggle");
  const mobileNav = $("#mobile-nav");
  if (navToggle && mobileNav) {
    navToggle.addEventListener("click", () => {
      mobileNav.hidden = !mobileNav.hidden;
    });
  }

  // ---- Toggle de rôle (login / register) ----
  const roleToggle = $("#role-toggle");
  if (roleToggle) {
    const roleInput = $("#role-input");
    $$("button", roleToggle).forEach((btn) => {
      btn.addEventListener("click", () => {
        $$("button", roleToggle).forEach((b) => {
          const on = b === btn;
          b.classList.toggle("active", on);
          b.setAttribute("aria-selected", on ? "true" : "false");
        });
        if (roleInput) roleInput.value = btn.dataset.role;
      });
    });
  }

  // ---- Connexion : liens de démo + mot de passe oublié ----
  $$("[data-demo]").forEach((a) => {
    a.addEventListener("click", (e) => {
      e.preventDefault();
      const email = a.dataset.demo;
      const emailInput = $("#email");
      const passInput = $("#password");
      if (emailInput) emailInput.value = email;
      if (passInput) passInput.value = "demo1234";
      if (roleToggle) {
        const role = email.includes("youssef") ? "vendeur" : "client";
        $$("button", roleToggle).forEach((b) => b.classList.toggle("active", b.dataset.role === role));
      }
    });
  });
  const forgot = $("#forgot");
  if (forgot) {
    forgot.addEventListener("click", (e) => {
      e.preventDefault();
      alert("Un lien de réinitialisation vous a été envoyé (démonstration).");
    });
  }

  // ---- Filtres du catalogue (AJAX) ----
  const filterForm = $("#filter-form");
  const resultsGrid = $("#results-grid");
  const resultsCount = $("#results-count");
  const priceSlider = $("#f-price");
  const priceVal = $("#f-price-val");
  const mobileFilterBtn = $("#mobile-filter-btn");

  if (priceSlider && priceVal) {
    const updatePrice = () => {
      const v = Number(priceSlider.value);
      priceVal.textContent = v >= 2000 ? "2000+ MAD" : v.toLocaleString("fr-FR") + " MAD";
    };
    priceSlider.addEventListener("input", updatePrice);
    updatePrice();
  }

  if (mobileFilterBtn) {
    mobileFilterBtn.addEventListener("click", () => {
      $("#filters")?.scrollIntoView({ behavior: "smooth" });
    });
  }

  // Actif uniquement pour le catalogue produits (pas la liste des artisans)
  if (filterForm && $("#f-cats")) {
    let timer = null;
    const buildQuery = () => {
      const fd = new FormData(filterForm);
      const params = new URLSearchParams();
      for (const [k, v] of fd.entries()) {
        if (k === "cat[]") params.append("cat[]", v);
        else if (v !== "") params.append(k, v);
      }
      return params.toString();
    };

    const refresh = async () => {
      try {
        const res = await fetch("/api/filter-products?" + buildQuery(), {
          headers: { "X-Requested-With": "XMLHttpRequest", Accept: "application/json" },
        });
        const data = await res.json();
        if (resultsGrid) resultsGrid.innerHTML = data.html;
        if (resultsCount) resultsCount.innerHTML = "<strong>" + data.count + "</strong> créations trouvées";
      } catch (_) {}
    };

    const schedule = () => {
      clearTimeout(timer);
      timer = setTimeout(refresh, 250);
    };

    filterForm.addEventListener("input", (e) => {
      if (["range", "search"].includes(e.target.type) || e.target.tagName === "SELECT") schedule();
    });
    filterForm.addEventListener("change", schedule);
    filterForm.addEventListener("submit", (e) => {
      e.preventDefault();
      refresh();
    });
  }

  // ---- Boutons de contact (produit) : enregistrement + ouverture ----
  $$("[data-contact]").forEach((btn) => {
    btn.addEventListener("click", async () => {
      const type = btn.dataset.contact;
      const productId = btn.dataset.product;
      const phone = (btn.dataset.phone || "").replace(/\s/g, "");
      const email = btn.dataset.email || "";

      fetch("/api/contact", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-TOKEN": csrf(),
        },
        body: JSON.stringify({ product_id: Number(productId), contact_type: type }),
      }).catch(() => {});

      if (type === "whatsapp") {
        const msg = encodeURIComponent("Bonjour, je suis intéressé(e) par cette création.");
        window.open("https://wa.me/" + phone.replace("+", "") + "?text=" + msg, "_blank");
      } else if (type === "telephone") {
        window.location.href = "tel:" + phone;
      } else {
        window.location.href = "mailto:" + email + "?subject=" + encodeURIComponent("Demande d'information — Artisana");
      }
    });
  });

  // ---- Zone d'import : aperçu + style drag ----
  const fileInput = $("#image");
  const fileName = $("#file-name");
  const dropzone = $("#dropzone");
  if (fileInput && fileName) {
    fileInput.addEventListener("change", () => {
      const files = fileInput.files ? Array.from(fileInput.files) : [];
      fileName.textContent = files.map((f) => f.name).join(", ");
      const preview = $("#upload-preview");
      if (preview) {
        preview.innerHTML = "";
        files.forEach((f) => {
          const url = URL.createObjectURL(f);
          preview.innerHTML += '<div class="thumb"><img src="' + url + '" alt="aperçu" /></div>';
        });
      }
    });
  }
  if (dropzone) {
    ["dragenter", "dragover"].forEach((ev) =>
      dropzone.addEventListener(ev, (e) => {
        e.preventDefault();
        dropzone.classList.add("drag");
      })
    );
    ["dragleave", "drop"].forEach((ev) =>
      dropzone.addEventListener(ev, (e) => {
        e.preventDefault();
        dropzone.classList.remove("drag");
      })
    );
    dropzone.addEventListener("drop", (e) => {
      if (e.dataTransfer.files.length && fileInput) {
        fileInput.files = e.dataTransfer.files;
        fileInput.dispatchEvent(new Event("change"));
      }
    });
  }

  // ---- Chips de catégories favorites (mon-compte) ----
  $$("[data-chip]").forEach((label) => {
    const input = $("input", label);
    if (!input) return;
    const sync = () => label.classList.toggle("off", !input.checked);
    label.addEventListener("click", (e) => {
      if (e.target !== input) {
        e.preventDefault();
        input.checked = !input.checked;
      }
      sync();
    });
    sync();
  });

  // ---- Galerie produit : miniatures ----
  const thumbs = $("#pdp-thumbs");
  if (thumbs) {
    const mainImg = $("#pdp-main-img");
    $$(".pdp-thumb", thumbs).forEach((btn) => {
      btn.addEventListener("click", () => {
        if (!mainImg) return;
        mainImg.src = btn.dataset.src;
        $$(".pdp-thumb", thumbs).forEach((b) => b.classList.toggle("active", b === btn));
      });
    });
  }

  // ---- Profil vendeur : aperçus avatar / bannière / couleur ----
  const avatarInput = $("#avatar");
  if (avatarInput) {
    avatarInput.addEventListener("change", () => {
      const f = avatarInput.files && avatarInput.files[0];
      const prev = $("#avatar-preview");
      if (f && prev) prev.src = URL.createObjectURL(f);
    });
  }
  const bannerInput = $("#banner");
  if (bannerInput) {
    bannerInput.addEventListener("change", () => {
      const f = bannerInput.files && bannerInput.files[0];
      const prev = $("#banner-preview");
      if (f && prev) {
        prev.style.backgroundImage = 'url("' + URL.createObjectURL(f) + '")';
        prev.innerHTML = "";
      }
    });
  }
  const colorInput = $("#theme_color");
  if (colorInput) {
    colorInput.addEventListener("input", () => {
      const prev = $("#banner-preview");
      if (prev && !prev.querySelector("img")) prev.style.background = colorInput.value;
    });
  }
})();