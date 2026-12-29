// Các hình minh họa bánh ngọt sắc nét (SVG) cho giao diện Sweet Cake Admin Panel

export function CakeSliceLogo({ className = "h-12 w-12" }) {
  return (
    <svg viewBox="0 0 64 64" fill="none" className={className} aria-hidden="true">
      <ellipse cx="32" cy="54" rx="22" ry="5" fill="#f9d5df" opacity="0.4" />
      <path d="M12 31L48 21L52 43L14 48L12 31Z" fill="#fde3d2" />
      <path d="M13 38L50 30L51 35L14 42L13 38Z" fill="#f27d9d" />
      <path d="M10 31C10 26 22 20 48 21L50 26C35 28 20 33 10 31Z" fill="#fff8f9" />
      <path d="M27 16C27 11.5 31 8 34 8C37 8 40 11.5 40 16C40 20 37 23 33.5 23C30 23 27 20 27 16Z" fill="#e11d48" />
      <path d="M31 8C32.5 5.5 35.5 5 37 7" stroke="#22c55e" strokeWidth="2.5" strokeLinecap="round" />
      <circle cx="23" cy="24" r="3" fill="#fb7185" />
      <circle cx="43" cy="22" r="2.5" fill="#fda4af" />
    </svg>
  );
}

export function StrawberryCakeArt({ className = "h-28 w-28" }) {
  return (
    <svg viewBox="0 0 120 120" fill="none" className={className} aria-hidden="true">
      <ellipse cx="60" cy="100" rx="46" ry="10" fill="#f6cad6" opacity="0.6" />
      <rect x="22" y="54" width="76" height="38" rx="10" fill="#fff7f8" stroke="#f3c6d3" strokeWidth="2" />
      <path d="M22 68C32 76 42 62 52 70C62 78 72 62 82 70C90 76 94 68 98 66V54H22V68Z" fill="#f47299" />
      <rect x="22" y="76" width="76" height="6" fill="#fda4af" opacity="0.55" />
      {/* Kem bơ */}
      <circle cx="34" cy="52" r="7" fill="#fff" />
      <circle cx="50" cy="50" r="8" fill="#fff" />
      <circle cx="70" cy="50" r="8" fill="#fff" />
      <circle cx="86" cy="52" r="7" fill="#fff" />
      {/* Dâu tây */}
      <path d="M40 42C40 34 46 28 50 28C54 28 58 34 58 42C58 48 54 52 49 52C44 52 40 48 40 42Z" fill="#e11d48" />
      <path d="M60 40C60 32 66 26 70 26C74 26 78 32 78 40C78 46 74 50 69 50C64 50 60 46 60 40Z" fill="#be123c" />
      <path d="M51 45C51 37 56 31 60 31C64 31 69 37 69 45C69 51 64 55 60 55C56 55 51 51 51 45Z" fill="#f43f5e" />
      <path d="M57 31L60 25L63 31" stroke="#16a34a" strokeWidth="2.5" strokeLinecap="round" strokeLinejoin="round" />
    </svg>
  );
}

export function MiniCakeThumb({ tone = "strawberry", className = "h-8 w-8" }) {
  const palettes = {
    chocolate: { sponge: "#6b372c", cream: "#9a5747", top: "#4a231b", garnish: "#f59e0b" },
    redvelvet: { sponge: "#be123c", cream: "#fff5f7", top: "#e11d48", garnish: "#fda4af" },
    cheese: { sponge: "#fde68a", cream: "#fef9c3", top: "#f59e0b", garnish: "#ef4444" },
    matcha: { sponge: "#65a30d", cream: "#ecfccb", top: "#4d7c0f", garnish: "#84cc16" },
    strawberry: { sponge: "#fda4af", cream: "#fff1f2", top: "#f43f5e", garnish: "#e11d48" },
  };
  const p = palettes[tone] ?? palettes.strawberry;

  return (
    <svg viewBox="0 0 40 40" fill="none" className={className} aria-hidden="true">
      <rect width="40" height="40" rx="10" fill="#fff5f7" />
      <path d="M8 21L29 14L32 28L10 31L8 21Z" fill={p.sponge} />
      <path d="M9 25L30 20L31 23L9.5 28L9 25Z" fill={p.cream} />
      <path d="M7.5 21C9 17 18 13.5 29 14L30 17.5C21 18.5 13 21.5 7.5 21Z" fill={p.top} />
      <circle cx="21" cy="13" r="3" fill={p.garnish} />
    </svg>
  );
}

export function CupcakeWatermark({ className = "h-24 w-24" }) {
  return (
    <svg viewBox="0 0 100 100" fill="none" className={className} aria-hidden="true">
      <path d="M26 52H74L67 84H33L26 52Z" stroke="currentColor" strokeWidth="2.5" strokeLinejoin="round" />
      <path d="M38 52L41 84M50 52V84M62 52L59 84" stroke="currentColor" strokeWidth="2" opacity="0.6" />
      <path
        d="M24 52C20 42 29 34 38 35C41 25 56 23 62 32C72 32 79 42 75 52H24Z"
        stroke="currentColor"
        strokeWidth="2.5"
        strokeLinejoin="round"
      />
      <circle cx="50" cy="21" r="5" stroke="currentColor" strokeWidth="2.5" />
    </svg>
  );
}
