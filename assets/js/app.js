/* أكاديمية مدار تك — منطق الصفحات */
(function () {
  const D = window.MADAR;
  const $ = (s, r = document) => r.querySelector(s);
  const esc = (s) => String(s ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const catName = (id) => (D.categories.find((c) => c.id === id) || {}).name || "";
  const store = {
    get(k, f) { try { return JSON.parse(localStorage.getItem(k)) ?? f; } catch (e) { return f; } },
    set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
  };
  const page = document.body.dataset.page;

  /* ---------- Header & footer ---------- */ 
  const links = [["index.html", "الرئيسية", "home"], ["courses.html", "الدورات", "courses"], ["plans.html", "الاشتراكات", "plans"], ["verify.html", "تحقّق من شهادة", "verify"]];
  const header = $("#site-header");
  if (header) {
    header.className = "site-header";
    header.innerHTML = `
      <div class="container"><nav class="nav" aria-label="القائمة الرئيسية">
        <a class="brand" href="index.html"><img src="assets/img/logo-white.png" alt="شعار مدار تك"><span><b>MADAR TECH</b><small>أكاديمية مدار للتدريب</small></span></a>
        <button class="menu-toggle" aria-label="فتح القائمة" aria-expanded="false">☰</button>
        <div class="nav-links">${links.map(([h, t, p]) => `<a href="${h}" class="${p === page || (p === "courses" && page === "course") ? "active" : ""}">${t}</a>`).join("")}</div>
               <div class="nav-actions">
          ${D.user && D.user.loggedIn
            ? `<div style="display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.14); padding:5px 14px 5px 6px; border-radius:999px;">
                 <span style="width:28px; height:28px; border-radius:50%; background:#a3e635; color:#0f172a; font-weight:700; font-size:13px; display:inline-flex; align-items:center; justify-content:center;">
                   ${esc(D.user.name.trim().charAt(0).toUpperCase())}
                 </span>
                 <span style="color:#fff; font-weight:600; font-size:14px;">${esc(D.user.name)}</span>
                 ${D.user.isAdmin ? `<a href="admin.php" style="background:#a3e635; color:#0f172a; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; text-decoration:none;">لوحة الإدارة</a>` : ''}
                 <a href="authen.php?logout=1" style="background:rgba(248,113,113,0.15); color:#fca5a5; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600; text-decoration:none;">خروج</a>
               </div>`
            : `<a class="btn btn-ghost" href="authen.php">تسجيل الدخول</a>
               <a class="btn btn-lime" href="plans.html">ابدأ التعلم</a>`
          }
        </div>


      </nav></div>`;
    const nav = $(".nav", header), tg = $(".menu-toggle", header);
    tg.addEventListener("click", () => { const o = nav.classList.toggle("open"); tg.setAttribute("aria-expanded", o); });
  }
  const footer = $("#site-footer");
  if (footer) {
    footer.className = "site-footer";
    footer.innerHTML = `
      <div class="container foot-grid">
        <div><img src="assets/img/logo-white.png" alt="شعار مدار تك" style="width:64px;margin-bottom:12px"><b style="color:#fff;font-size:18px">MADAR TECH</b><p style="margin:8px 0 0;font-size:14px;line-height:1.8">مساحة عمل وتدريب تقني — ${esc(D.site.address)}</p></div>
        <div><h4>المنصة</h4><a href="courses.html">الدورات</a><a href="plans.html">الاشتراكات</a><a href="verify.html">التحقق من الشهادات</a></div>
        <div><h4>مدار تك</h4><a href="index.html#about">عن المساحة</a><a href="#">اشتراكات المساحة</a><a href="#">حجز القاعات</a></div>
        <div><h4>تابعنا</h4><a href="${D.site.instagram}" target="_blank" rel="noopener">انستغرام</a><a href="${D.site.linkedin}" target="_blank" rel="noopener">لينكدإن</a><a href="${D.site.facebook}" target="_blank" rel="noopener">فيسبوك</a></div>
      </div>
      <div class="container copy">© ${new Date().getFullYear()} Madar Tech. جميع الحقوق محفوظة.</div>`;
  }

  /* ---------- Course card ---------- */
  function card(c) {
    return `<a class="card" href="course.html?id=${encodeURIComponent(c.id)}">
      <div class="card-thumb thumb-${c.theme === "lime" ? "lime" : "navy"}">${window.MADAR_ICON ? MADAR_ICON(c.icon, c.title) : ""}
        <span class="badge ${c.type === "free" ? "badge-free" : "badge-paid"}">${c.type === "free" ? "مجانية" : "مدفوعة"}</span>
        <span class="card-videos">▶ ${esc(c.videos)}</span></div>
      <div class="card-body">
        <span class="card-cat">${esc(catName(c.category))} · ${esc(c.level)}</span>
        <span class="card-title">${esc(c.title)}</span>
        <span class="card-trainer">المدرّب: ${esc(c.trainer)}</span>
        <div class="meta"><span>⏱ ${esc(c.hours)}</span><span>◎ ${esc(c.mode)}</span><span>✓ شهادة</span></div>
        <div class="card-foot"><b>${esc(c.price)}</b><span>التفاصيل ←</span></div>
      </div></a>`;
  }

  function wireTabs(root, onPick) {
    root.querySelectorAll(".tab").forEach((b) => b.addEventListener("click", () => {
      root.querySelectorAll(".tab").forEach((x) => x.setAttribute("aria-selected", "false"));
      b.setAttribute("aria-selected", "true"); onPick(b.dataset.v);
    }));
  }

  /* ---------- Home ---------- */
  if (page === "home") {
    $("#cats").innerHTML = D.categories.slice(0, 4).map((c) => `<a class="cat" href="courses.html?cat=${c.id}"><span class="ic">${MADAR_ICON(c.icon3d, c.name)}</span><b>${esc(c.name)}</b><span>${esc(c.desc)}</span></a>`).join("");
    const grid = $("#featured");
    const draw = (t) => { grid.innerHTML = D.courses.filter((c) => t === "all" || c.type === t).slice(0, 6).map(card).join(""); };
    draw("all"); wireTabs($("#featured-tabs"), draw);
    $("#home-search").addEventListener("submit", (e) => { e.preventDefault(); location.href = "courses.html?q=" + encodeURIComponent($("#q").value.trim()); });
    $("#monthly-price").textContent = D.site.monthlyPrice;
  }

  /* ---------- Catalog ---------- */
  if (page === "courses") {
    const params = new URLSearchParams(location.search);
    const state = { type: "all", cats: new Set(params.get("cat") ? [params.get("cat")] : []), level: "", q: params.get("q") || "", sort: "new" };
    $("#cq").value = state.q;
    $("#f-cats").innerHTML = D.categories.map((c) => `<label><input type="checkbox" value="${c.id}" ${state.cats.has(c.id) ? "checked" : ""}>${esc(c.name)}</label>`).join("");
    const render = () => {
      let list = D.courses.filter((c) =>
        (state.type === "all" || c.type === state.type) &&
        (!state.cats.size || state.cats.has(c.category)) &&
        (!state.level || c.level === state.level) &&
        (!state.q || (c.title + " " + c.summary + " " + catName(c.category)).toLowerCase().includes(state.q.toLowerCase())));
      if (state.sort === "free") list = [...list].sort((a, b) => (a.type === "free" ? -1 : 1) - (b.type === "free" ? -1 : 1));
      $("#count").textContent = list.length;
      $("#catalog").innerHTML = list.length ? list.map(card).join("") : `<div class="empty">ما في دورات بتطابق اختيارك. جرّب تغيّر الفلاتر.</div>`;
    };
    document.querySelectorAll('input[name="type"]').forEach((r) => r.addEventListener("change", () => { state.type = r.value; render(); }));
    document.querySelectorAll('input[name="level"]').forEach((r) => r.addEventListener("change", () => { state.level = r.value; render(); }));
    $("#f-cats").addEventListener("change", (e) => { e.target.checked ? state.cats.add(e.target.value) : state.cats.delete(e.target.value); render(); });
    $("#cq").addEventListener("input", (e) => { state.q = e.target.value.trim(); render(); });
    $("#catalog-search").addEventListener("submit", (e) => e.preventDefault());
    $("#sort").addEventListener("change", (e) => { state.sort = e.target.value; render(); });
    $("#reset").addEventListener("click", () => {
      state.type = "all"; state.cats.clear(); state.level = ""; state.q = ""; $("#cq").value = "";
      document.querySelectorAll(".filters input").forEach((i) => (i.checked = i.value === "all" || i.value === ""));
      render();
    });
    render();
  }

  /* ---------- Course details ---------- */
  if (page === "course") {
    const id = new URLSearchParams(location.search).get("id") || D.courses[0].id;
    const c = D.courses.find((x) => x.id === id) || D.courses[0];
    document.title = c.title + " — أكاديمية مدار تك";
    const lessonCount = c.units.reduce((n, u) => n + u.lessons.length, 0);
    $("#c-crumb").textContent = catName(c.category);
    $("#c-tags").innerHTML = `<span class="tag tag-lime">${c.type === "free" ? "مجانية" : "مدفوعة"}</span>${c.partner ? `<span class="tag">${esc(c.partner)}</span>` : ""}<span class="tag">شهادة معتمدة P.T.A</span>`;
    $("#c-title").textContent = c.title;
    $("#c-summary").textContent = c.summary;
    $("#c-meta").innerHTML = `<span>⏱ ${esc(c.hours)}</span><span>◷ ${esc(c.schedule)}</span><span>◎ ${esc(c.mode)}</span><span>▶ ${esc(c.videos)}</span><span>المستوى: ${esc(c.level)}</span><span>المدرّب: <b style="color:var(--lime)">${esc(c.trainer)}</b></span>`;
    $("#c-learn").innerHTML = c.learn.map((l) => `<span>✓ ${esc(l)}</span>`).join("");
    $("#c-units-meta").textContent = `${c.units.length} محاور · ${lessonCount} درس · ${c.hours}`;
    $("#c-units").innerHTML = c.units.map((u, i) => `
      <div class="unit">
        <button class="unit-btn" aria-expanded="${i === 0}" aria-controls="u${i}"><span class="unit-n">${i + 1}</span><span class="unit-t"><b>${esc(u.title)}</b><span>${u.lessons.length} دروس</span></span><span class="unit-sign">${i === 0 ? "−" : "+"}</span></button>
        <div class="lessons" id="u${i}" ${i === 0 ? "" : "hidden"}>${u.lessons.map((l, j) => `
          <a href="lesson.html?id=${c.id}&u=${i}&l=${j}"><span class="l-ic">▶</span><span class="l-t">${esc(l[0])}</span>${l[2] === "free" ? '<span class="chip chip-free">مجاني</span>' : l[2] === "task" ? '<span class="chip chip-task">مهمة</span>' : ""}<span class="l-d">${esc(l[1])}</span></a>`).join("")}
        </div></div>`).join("");
    document.querySelectorAll(".unit-btn").forEach((b) => b.addEventListener("click", () => {
      const open = b.getAttribute("aria-expanded") === "true";
      b.setAttribute("aria-expanded", !open); b.querySelector(".unit-sign").textContent = open ? "+" : "−";
      document.getElementById(b.getAttribute("aria-controls")).hidden = open;
    }));
    $("#c-trainer").textContent = c.trainer;
    $("#c-avatar").textContent = c.trainer.replace(/^م\.\s*/, "").trim().charAt(0) || "م";
    $("#c-cert-name").textContent = c.title;
    $("#c-img").src = c.image;
    $("#c-price").textContent = c.price;
    $("#c-old").textContent = c.oldPrice || "";
    $("#c-enroll").textContent = c.type === "free" ? "ابدأ مجاناً" : "سجّل بالدورة";
    $("#c-enroll").href = c.type === "free" ? `lesson.html?id=${c.id}` : "plans.html";
    $("#c-preview").href = `lesson.html?id=${c.id}`;
    if (c.type === "free") $("#c-sub").remove();
  }

  /* ---------- Lesson player ---------- */
  if (page === "lesson") {
    const p = new URLSearchParams(location.search);
    const c = D.courses.find((x) => x.id === p.get("id")) || D.courses[0];
    const flat = []; c.units.forEach((u, ui) => u.lessons.forEach((l, li) => flat.push({ u: ui, l: li, t: l[0], d: l[1], unit: u.title })));
    let cur = Math.max(0, flat.findIndex((x) => x.u === +(p.get("u") || 0) && x.l === +(p.get("l") || 0)));
    const key = "madar-progress-" + c.id;
    const done = new Set(store.get(key, []));
    $("#back").href = "course.html?id=" + c.id; $("#back").textContent = "← " + c.title;
    const draw = () => {
      const x = flat[cur];
      $("#l-title").textContent = `المحور ${x.u + 1} · ${x.t}`;
      const pct = Math.round((done.size / flat.length) * 100);
      $("#pct").textContent = `تقدّمك ${pct}%`; $("#bar").style.width = pct + "%";
      $("#video").innerHTML = c.video
        ? (/\.mp4($|\?)/.test(c.video) ? `<video controls src="${esc(c.video)}"></video>` : `<iframe src="${esc(c.video)}" title="${esc(x.t)}" allowfullscreen></iframe>`)
        : `<div class="video-ph"><img src="${esc(c.image)}" alt=""><button class="play" aria-label="تشغيل"><svg width="30" height="30" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="7 4 20 12 7 20"/></svg></button></div>`;
      $("#list").innerHTML = flat.map((f, i) => `<button class="s-item ${i === cur ? "now" : done.has(i) ? "done" : ""}" data-i="${i}"><span class="s-dot">${done.has(i) ? "✓" : i === cur ? "▶" : i + 1}</span><span style="flex:1"><span>${esc(f.t)}</span><small>المحور ${f.u + 1} · ${esc(f.d)}</small></span></button>`).join("");
      $("#list").querySelectorAll(".s-item").forEach((b) => b.addEventListener("click", () => { cur = +b.dataset.i; draw(); }));
      $("#prev").disabled = cur === 0;
    };
    $("#next").addEventListener("click", () => { done.add(cur); store.set(key, [...done]); if (cur < flat.length - 1) cur++; draw(); });
    $("#prev").addEventListener("click", () => { if (cur > 0) { cur--; draw(); } });
    document.querySelectorAll(".ptab").forEach((b) => b.addEventListener("click", () => {
      document.querySelectorAll(".ptab").forEach((x) => x.setAttribute("aria-selected", "false")); b.setAttribute("aria-selected", "true");
      document.querySelectorAll(".pane").forEach((pn) => (pn.hidden = pn.id !== "pane-" + b.dataset.v));
    }));
    draw();
  }

  /* ---------- Plans ---------- */
  if (page === "plans") {
  $("#monthly-price").textContent = D.site.monthlyPrice;
  document.querySelectorAll('a[href="#"]').forEach(a => {
    if (a.textContent.includes("اشترك الآن")) a.href = "checkout.php?plan=monthly";
    if (a.textContent.includes("سجّل مجاناً")) a.href = "authen.php";
  });
}


  /* ---------- Verify ---------- */
  if (page === "verify") {
    const out = $("#result");
    const check = (code) => {
      code = code.trim().toUpperCase(); if (!code) { out.innerHTML = ""; return; }
      const r = D.certificates[code];
      out.innerHTML = r
        ? `<div class="result-ok" role="status"><b style="font-size:20px;color:var(--green)">✓ شهادة صحيحة وموثّقة</b>
            <div class="result-grid"><span>رقم الشهادة</span><b dir="ltr" style="text-align:right">${esc(code)}</b><span>اسم المتدرب</span><b>${esc(r.name)}</b><span>الدورة</span><b>${esc(r.course)}</b><span>عدد الساعات</span><b>${esc(r.hours)}</b><span>تاريخ الإصدار</span><b>${esc(r.date)}</b><span>الاعتماد</span><b>نقابة المدربين الفلسطينيين P.T.A</b></div></div>`
        : `<div class="result-bad" role="alert"><b style="font-size:18px">✕ ما لقينا شهادة بهاد الرقم</b><p style="margin:8px 0 0">تأكد من الرقم المكتوب على الشهادة، أو تواصل مع إدارة مدار.</p></div>`;
    };
    $("#verify-form").addEventListener("submit", (e) => { e.preventDefault(); const v = $("#cid").value; check(v); history.replaceState(null, "", "?code=" + encodeURIComponent(v.trim())); });
    const initial = new URLSearchParams(location.search).get("code");
    if (initial) { $("#cid").value = initial; check(initial); }
  }
})();
// ربط أزرار التسجيل والاشتراك بصفحة الدفع checkout.php تلقائياً
document.addEventListener("DOMContentLoaded", () => {
  const params = new URLSearchParams(window.location.search);
  const currentCourseId = params.get("id");

  document.querySelectorAll("a, button").forEach((el) => {
    const text = el.textContent.trim();

    // 1. زر "سجّل بالدورة" داخل صفحة تفاصيل الدورة
    if (text.includes("سجّل بالدورة") && currentCourseId) {
      el.setAttribute("href", `checkout.php?course=${encodeURIComponent(currentCourseId)}`);
      if (el.tagName === "BUTTON") {
        el.onclick = () => window.location.href = `checkout.php?course=${encodeURIComponent(currentCourseId)}`;
      }
    }

    // 2. زر "اشترك الآن" في صفحة الباقات (الاشتراك الشهري)
    if (text.includes("اشترك الآن")) {
      el.setAttribute("href", "checkout.php?plan=monthly");
      if (el.tagName === "BUTTON") {
        el.onclick = () => window.location.href = "checkout.php?plan=monthly";
      }
    }
  });
});
// دوال حفظ التقدّم وتسليم المهام في MySQL
async function markLessonCompleteDB(courseId, lessonTitle) {
  const res = await fetch("api-progress.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ action: "complete_lesson", course_id: courseId, lesson_title: lessonTitle })
  });
  const data = await res.json();
  if (data.status === "error") alert(data.message);
}

async function submitTaskDB(courseId, lessonTitle, taskLink) {
  const res = await fetch("api-progress.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ action: "submit_task", course_id: courseId, lesson_title: lessonTitle, task_link: taskLink })
  });
  const data = await res.json();
  alert(data.message);
}
