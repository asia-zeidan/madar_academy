/* أيقونات 3D للدورات بألوان مدار — SVG خفيف بدون صور خارجية
   الاستخدام: MADAR_ICON('fullstack')  — المفاتيح تحت في ICONS */
(function () {
  const P = {
    L: ["#F4FFA6", "#C9E63A", "#7F9618"], // lime
    W: ["#FFFFFF", "#CBD6E2", "#8597AC"], // white
    N: ["#3A72A8", "#08325A", "#01121F"], // navy
    G: ["#4CD3A0", "#0B6B4F", "#053E2D"]  // green
  };
  let n = 0;
  function defs(uid) {
    return `<defs>${Object.entries(P).map(([k, c]) => `<linearGradient id="${uid}${k}" gradientUnits="userSpaceOnUse" x1="40" y1="10" x2="110" y2="150"><stop offset="0" stop-color="${c[0]}"/><stop offset="1" stop-color="${c[1]}"/></linearGradient>`).join("")}
      <filter id="${uid}b" x="-50%" y="-50%" width="200%" height="200%"><feGaussianBlur stdDeviation="5"/></filter>
      <filter id="${uid}s" x="-20%" y="-20%" width="140%" height="140%"><feDropShadow dx="0" dy="3" stdDeviation="2.5" flood-color="#000" flood-opacity=".25"/></filter></defs>`;
  }
  // جسم مجسّم: طبقة سفلية غامقة (العمق) + وجه متدرّج + لمعة
  function solid(uid, k, shape, dy = 7) {
    return `<g transform="translate(0 ${dy})" fill="${P[k][2]}" stroke="${P[k][2]}">${shape}</g><g fill="url(#${uid}${k})" stroke="url(#${uid}${k})" filter="url(#${uid}s)">${shape}</g>`;
  }
  const shadow = (uid, cx = 80, cy = 140, rx = 46) => `<ellipse cx="${cx}" cy="${cy}" rx="${rx}" ry="9" fill="#000" opacity=".28" filter="url(#${uid}b)"/>`;
  const shine = (d) => `<path d="${d}" fill="#fff" opacity=".55"/>`;
  const plate = (y) => `<path d="M80 ${y} L132 ${y + 25} L80 ${y + 50} L28 ${y + 25} Z" stroke-width="0"/>`;
  const star = (x, y, s, fill) => `<path d="M${x} ${y - s} Q${x + s * .18} ${y - s * .18} ${x + s} ${y} Q${x + s * .18} ${y + s * .18} ${x} ${y + s} Q${x - s * .18} ${y + s * .18} ${x - s} ${y} Q${x - s * .18} ${y - s * .18} ${x} ${y - s}Z" fill="${fill}"/>`;

  const ICONS = {
    /* Full Stack: طبقات المشروع فوق بعض + لمعة ذكاء اصطناعي */
    fullstack: (u) => shadow(u, 80, 140, 50) +
      solid(u, "W", plate(84), 9) + solid(u, "G", plate(60), 9) + solid(u, "L", plate(36), 9) +
      `<path d="M66 58 l-9 5 9 5 M94 58 l9 5 -9 5 M84 54 l-8 18" fill="none" stroke="#03213D" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" transform="translate(0 3)"/>` +
      shine("M80 40 L118 58 L112 60 L80 45 Z") + star(128, 26, 11, "#fff") + star(34, 40, 6, "#D9F151"),

    /* الذكاء الاصطناعي للمعلّمات: شريحة AI + قبعة تخرج */
    "ai-teachers": (u) => shadow(u) +
      solid(u, "W", `<g stroke-width="0">${[52, 70, 88, 106].map((x) => `<rect x="${x - 4}" y="34" width="8" height="16" rx="3"/><rect x="${x - 4}" y="118" width="8" height="16" rx="3"/>`).join("")}${[60, 80, 100].map((y) => `<rect x="30" y="${y - 4}" width="16" height="8" rx="3"/><rect x="114" y="${y - 4}" width="16" height="8" rx="3"/>`).join("")}</g>`, 5) +
      solid(u, "L", `<rect x="42" y="44" width="76" height="76" rx="18" stroke-width="0"/>`, 8) +
      `<rect x="54" y="56" width="52" height="52" rx="12" fill="#03213D"/><text x="80" y="91" text-anchor="middle" font-family="Arial,sans-serif" font-weight="900" font-size="26" fill="#D9F151">AI</text>` +
      shine("M50 50 Q52 48 62 48 L100 48 Q90 52 56 54 Z") +
      solid(u, "N", `<path d="M112 22 L140 32 L112 42 L84 32 Z" stroke-width="0"/>`, 4) + `<path d="M132 35 v12" stroke="#D9F151" stroke-width="3" stroke-linecap="round"/><circle cx="132" cy="49" r="3.5" fill="#D9F151"/>`,

    /* UX/UI: ريشة قلم التصميم + دوائر ألوان */
    uxui: (u) => shadow(u) +
      solid(u, "G", `<circle cx="40" cy="52" r="17" stroke-width="0"/>`, 5) + solid(u, "W", `<circle cx="124" cy="44" r="13" stroke-width="0"/>`, 5) +
      solid(u, "L", `<path d="M80 22 L114 72 L98 116 H62 L46 72 Z" stroke-width="0" stroke-linejoin="round"/>`, 8) +
      `<path d="M80 30 V70" stroke="#03213D" stroke-width="4" stroke-linecap="round"/><circle cx="80" cy="76" r="8" fill="#03213D"/>` +
      solid(u, "N", `<rect x="58" y="116" width="44" height="16" rx="5" stroke-width="0"/>`, 5) +
      shine("M80 26 L68 46 L72 46 Z"),

    /* Front-End: نافذة متصفح + مؤشر */
    frontend: (u) => shadow(u, 80, 142, 54) +
      solid(u, "W", `<rect x="22" y="34" width="116" height="86" rx="14" stroke-width="0"/>`, 8) +
      `<path d="M22 48 a14 14 0 0 1 14 -14 h88 a14 14 0 0 1 14 14 v6 h-116z" fill="#D9F151"/>` +
      `<circle cx="36" cy="45" r="3.5" fill="#03213D"/><circle cx="47" cy="45" r="3.5" fill="#03213D"/><circle cx="58" cy="45" r="3.5" fill="#03213D"/>` +
      `<text x="80" y="98" text-anchor="middle" font-family="Consolas,monospace" font-weight="900" font-size="28" fill="#03213D">&lt;/&gt;</text>` +
      solid(u, "L", `<path d="M108 92 L134 112 L121 114 L128 128 L121 131 L114 117 L105 125 Z" stroke-width="0" stroke-linejoin="round"/>`, 5),

    /* معمارية الويب: سيرفرات متصلة */
    architecture: (u) => shadow(u, 80, 144, 48) +
      [30, 62, 94].map((y, i) => solid(u, i === 1 ? "L" : "W", `<rect x="36" y="${y}" width="88" height="26" rx="9" stroke-width="0"/>`, 6) +
        `<circle cx="52" cy="${y + 13}" r="4.5" fill="${i === 1 ? "#03213D" : "#0B6B4F"}"/><rect x="66" y="${y + 10}" width="40" height="6" rx="3" fill="#03213D" opacity=".35"/>`).join("") +
      solid(u, "G", `<circle cx="138" cy="34" r="9" stroke-width="0"/>`, 3) + `<path d="M124 43 L138 43 L138 43" stroke="#D9F151" stroke-width="3"/>`,

    /* أدوات AI: روبوت */
    robot: (u) => shadow(u) +
      `<path d="M80 26 V44" stroke="#CBD6E2" stroke-width="5" stroke-linecap="round"/>` + solid(u, "L", `<circle cx="80" cy="24" r="9" stroke-width="0"/>`, 3) +
      solid(u, "G", `<rect x="24" y="70" width="14" height="30" rx="6" stroke-width="0"/><rect x="122" y="70" width="14" height="30" rx="6" stroke-width="0"/>`, 5) +
      solid(u, "W", `<rect x="34" y="44" width="92" height="78" rx="26" stroke-width="0"/>`, 8) +
      `<rect x="46" y="58" width="68" height="44" rx="16" fill="#03213D"/><circle cx="66" cy="80" r="8" fill="#D9F151"/><circle cx="94" cy="80" r="8" fill="#D9F151"/><path d="M72 94 q8 5 16 0" stroke="#D9F151" stroke-width="3" fill="none" stroke-linecap="round"/>` +
      shine("M44 54 Q46 48 60 48 L96 48 Q70 52 48 60 Z"),

    /* احتياطي: كتاب */
    book: (u) => shadow(u) + solid(u, "L", `<path d="M30 40 Q55 30 80 44 V124 Q55 110 30 120 Z M130 40 Q105 30 80 44 V124 Q105 110 130 120 Z" stroke-width="0"/>`, 7),
    /* عمل حر: عملة */
    coin: (u) => shadow(u) + solid(u, "L", `<circle cx="80" cy="76" r="48" stroke-width="0"/>`, 10) + `<circle cx="80" cy="76" r="36" fill="none" stroke="#7F9618" stroke-width="3"/><text x="80" y="94" text-anchor="middle" font-family="Arial" font-weight="900" font-size="48" fill="#03213D">$</text>`
  };

  window.MADAR_ICON = function (key, label) {
    const u = "mi" + (++n) + "_";
    const draw = ICONS[key] || ICONS.book;
    return `<svg viewBox="0 0 160 160" class="icon3d" role="img" aria-label="${label || ""}">${defs(u)}${draw(u)}</svg>`;
  };
})();
