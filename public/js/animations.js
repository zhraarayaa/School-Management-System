document.addEventListener("DOMContentLoaded", () => {
  // 0. Pastikan semua Bootstrap Modal berada langsung di dalam <body> agar tidak terjebak di dalam tabel/card
  document.querySelectorAll(".modal").forEach((modal) => {
    document.body.appendChild(modal);
  });

  // 1. Tambahkan Live Sparkline & Indikator Pulse pada Kartu Statistik (Posisi Rapi di Pojok Kanan)
  const statCards = document.querySelectorAll(".row.g-3 .card-clean");
  const waveColors = ["#6366f1", "#ec4899", "#0ea5e9", "#10b981"];

  statCards.forEach((card, idx) => {
    const color = waveColors[idx % waveColors.length];
    const pulseDot = document.createElement("span");
    pulseDot.className = "live-pulse-dot";
    pulseDot.style.cssText = "position:absolute; right:16px; top:14px; pointer-events:none;";
    card.appendChild(pulseDot);

    const sparkWrap = document.createElement("div");
    sparkWrap.style.cssText = "position:absolute; right:16px; bottom:12px; pointer-events:none; opacity:0.85;";
    sparkWrap.innerHTML = `
            <svg class="mini-sparkline" width="52" height="22" viewBox="0 0 52 22" fill="none">
                <path d="M2 16 Q 12 4, 22 13 T 42 8 T 50 5" stroke="${color}" stroke-width="2.2" stroke-linecap="round" fill="none"/>
            </svg>
        `;
    card.appendChild(sparkWrap);
  });

  // 2. Magnetic Wave Text
  const waveTargets = document.querySelectorAll(".wave-text, .wave-text-white");
  waveTargets.forEach((el) => {
    const isWhite = el.classList.contains("wave-text-white");
    const text = el.textContent.trim();
    el.innerHTML = "";

    const spans = [...text].map((char) => {
      const span = document.createElement("span");
      span.innerHTML = char === " " ? " " : char;
      el.appendChild(span);
      return span;
    });

    el.addEventListener("mousemove", (e) => {
      const rect = el.getBoundingClientRect();
      const mouseX = e.clientX - rect.left;

      spans.forEach((span) => {
        const spanRect = span.getBoundingClientRect();
        const spanCenter = (spanRect.left - rect.left) + spanRect.width / 2;
        const distance = Math.abs(mouseX - spanCenter);
        const maxDistance = 75;

        if (distance < maxDistance) {
          const power = Math.cos((distance / maxDistance) * (Math.PI / 2));
          const lift = -7 * power;
          const scale = 1 + 0.16 * power;
          span.style.transform = `translateY(${lift}px) scale(${scale})`;
          span.style.color = isWhite ? "#fef08a" : "#6366f1";
        } else {
          span.style.transform = "translateY(0) scale(1)";
          span.style.color = "";
        }
      });
    });

    el.addEventListener("mouseleave", () => {
      spans.forEach((span) => {
        span.style.transform = "translateY(0) scale(1)";
        span.style.color = "";
      });
    });
  });

  // 3. Spotlight Kursor pada Kartu
  const cards = document.querySelectorAll(".card-clean");
  cards.forEach((card) => {
    card.addEventListener("mousemove", (e) => {
      const rect = card.getBoundingClientRect();
      card.style.setProperty("--mouse-x", `${e.clientX - rect.left}px`);
      card.style.setProperty("--mouse-y", `${e.clientY - rect.top}px`);
    });
  });

  // 4. Animasi Angka Naik (Count-Up)
  const counters = document.querySelectorAll(".count-up");
  counters.forEach((counter) => {
    const rawText = counter.innerText.replace(/\./g, "").trim();
    const target = parseInt(rawText, 10);
    if (isNaN(target) || target === 0) return;

    let current = 0;
    const step = Math.max(1, Math.ceil(target / 20));
    const timer = setInterval(() => {
      current += step;
      if (current >= target) {
        counter.innerText = target.toLocaleString("id-ID");
        clearInterval(timer);
      } else {
        counter.innerText = current.toLocaleString("id-ID");
      }
    }, 25);
  });

  // 5. Animasi Efek Mengetik (Typewriter) Otomatis pada Subjudul Dashboard
  const subtitle = document.querySelector(".content-body p.text-muted");
  if (subtitle && subtitle.textContent.trim().length > 0) {
    const fullText = subtitle.textContent.trim();
    subtitle.textContent = "";
    subtitle.style.borderRight = "2px solid #6366f1";
    subtitle.style.display = "inline-block";
    subtitle.style.paddingRight = "4px";
    subtitle.style.whiteSpace = "pre-wrap";

    let i = 0;
    const typeInterval = setInterval(() => {
      subtitle.textContent += fullText.charAt(i);
      i++;
      if (i >= fullText.length) {
        clearInterval(typeInterval);
        setTimeout(() => {
          subtitle.style.borderRight = "none";
        }, 800);
      }
    }, 28);
  }

  // 6. Animasi Gelombang Otomatis pada Judul Utama (h4)
  const mainTitle = document.querySelector(".content-body h4.fw-bold");
  if (mainTitle) {
    const raw = mainTitle.textContent.trim();
    mainTitle.innerHTML = [...raw]
      .map((ch, idx) => `<span style="display:inline-block; animation: autoTitleWave 2.8s ease-in-out ${idx * 0.06}s infinite;">${ch === " " ? " " : ch}</span>`)
      .join("");
  }

  // 7. Otomatis Aktifkan Count-Up pada Angka Kartu Statistik
  document.querySelectorAll(".row.g-3 .card-clean h3, .row.g-3 .card-clean h4, .row.g-3 .card-clean .fs-3").forEach((numEl) => {
    const val = parseInt(numEl.textContent.replace(/\./g, "").trim(), 10);
    if (!isNaN(val) && val > 0) {
      let cur = 0;
      const timer = setInterval(() => {
        cur += 1;
        numEl.textContent = cur.toLocaleString("id-ID");
        if (cur >= val) clearInterval(timer);
      }, Math.max(40, Math.floor(600 / val)));
    }
  });

  // 8. Otomatis Buat Tombol Hamburger & Overlay Sidebar untuk Tampilan Mobile
  const sidebar = document.querySelector(".sidebar");
  const topbar = document.querySelector(".topbar");

  if (sidebar && topbar && !document.querySelector(".mobile-menu-btn")) {
    const overlay = document.createElement("div");
    overlay.className = "sidebar-overlay";
    document.body.appendChild(overlay);

    const toggleBtn = document.createElement("button");
    toggleBtn.type = "button";
    toggleBtn.className = "mobile-menu-btn";
    toggleBtn.setAttribute("aria-label", "Buka Menu");
    toggleBtn.innerHTML = '<i class="bi bi-list"></i>';

    const leftGroup = topbar.firstElementChild || topbar;
    leftGroup.style.display = "flex";
    leftGroup.style.alignItems = "center";
    leftGroup.prepend(toggleBtn);

    const openSidebar = () => {
      sidebar.classList.add("mobile-open");
      overlay.classList.add("show");
    };

    const closeSidebar = () => {
      sidebar.classList.remove("mobile-open");
      overlay.classList.remove("show");
    };

    toggleBtn.addEventListener("click", () => {
      sidebar.classList.contains("mobile-open") ? closeSidebar() : openSidebar();
    });

    overlay.addEventListener("click", closeSidebar);

    sidebar.querySelectorAll("a.nav-item-link").forEach((link) => {
      link.addEventListener("click", () => {
        if (window.innerWidth < 992) closeSidebar();
      });
    });
  }
});