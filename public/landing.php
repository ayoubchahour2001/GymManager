<?php
// Fetch upcoming active classes for the landing page showcase
$landingClasses = [];
try {
    $db = Database::connect();
    $res = $db->query(
        "SELECT class_name, trainer_name, schedule, duration_minutes, location, price, available_spots
         FROM view_classes_detail
         WHERE active = 1 AND schedule >= NOW()
         ORDER BY schedule ASC LIMIT 6"
    );
    if ($res) $landingClasses = $res->fetch_all(MYSQLI_ASSOC);
} catch (\Throwable $e) { /* silencioso en landing */ }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GymManager — Gestiona tu gimnasio sin esfuerzo</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
/* ─── RESET & BASE ─────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --green:       #22c55e;
  --green-dim:   #16a34a;
  --green-glow:  rgba(34,197,94,.18);
  --bg:          #060612;
  --bg-2:        #0d0d1f;
  --surface:     rgba(255,255,255,.04);
  --surface-hov: rgba(255,255,255,.07);
  --border:      rgba(255,255,255,.08);
  --text:        #f1f5f9;
  --text-muted:  #94a3b8;
  --text-dim:    #475569;
  --radius:      16px;
  --radius-sm:   10px;
}

html { scroll-behavior: smooth; }

body {
  font-family: 'Inter', sans-serif;
  background: var(--bg);
  color: var(--text);
  line-height: 1.6;
  overflow-x: hidden;
}

/* ─── SCROLLBAR ────────────────────────────────────────────── */
::-webkit-scrollbar { width: 5px; }
::-webkit-scrollbar-track { background: var(--bg); }
::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 5px; }

/* ─── UTILITIES ────────────────────────────────────────────── */
.container { max-width: 1120px; margin: 0 auto; padding: 0 24px; }

.gradient-text {
  background: linear-gradient(135deg, #fff 30%, var(--green) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.tag {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--green);
  background: var(--green-glow);
  border: 1px solid rgba(34,197,94,.25);
  padding: 5px 14px;
  border-radius: 999px;
}

.tag::before {
  content: '';
  width: 6px; height: 6px;
  background: var(--green);
  border-radius: 50%;
  animation: blink 1.8s ease infinite;
}

@keyframes blink {
  0%,100% { opacity:1; }
  50%      { opacity:.3; }
}

.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 13px 28px;
  background: var(--green);
  color: #fff;
  font-size: 15px;
  font-weight: 600;
  border-radius: var(--radius-sm);
  border: none;
  cursor: pointer;
  text-decoration: none;
  transition: background .2s, transform .2s, box-shadow .2s;
  box-shadow: 0 0 0 0 var(--green-glow);
}
.btn-primary:hover {
  background: var(--green-dim);
  transform: translateY(-2px);
  box-shadow: 0 8px 30px var(--green-glow);
}

.btn-ghost {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 13px 28px;
  background: transparent;
  color: var(--text-muted);
  font-size: 15px;
  font-weight: 500;
  border-radius: var(--radius-sm);
  border: 1px solid var(--border);
  cursor: pointer;
  text-decoration: none;
  transition: border-color .2s, color .2s, background .2s;
}
.btn-ghost:hover {
  border-color: rgba(255,255,255,.2);
  color: #fff;
  background: var(--surface);
}

/* ─── ANIMATED BACKGROUND ─────────────────────────────────── */
.bg-mesh {
  position: fixed;
  inset: 0;
  z-index: 0;
  pointer-events: none;
  overflow: hidden;
}
.bg-mesh::before,
.bg-mesh::after {
  content: '';
  position: absolute;
  border-radius: 50%;
  filter: blur(120px);
  opacity: .35;
  animation: drift 14s ease-in-out infinite alternate;
}
.bg-mesh::before {
  width: 700px; height: 700px;
  top: -200px; left: -200px;
  background: radial-gradient(circle, #1a3a5c 0%, transparent 70%);
}
.bg-mesh::after {
  width: 600px; height: 600px;
  bottom: -150px; right: -150px;
  background: radial-gradient(circle, rgba(34,197,94,.25) 0%, transparent 70%);
  animation-direction: alternate-reverse;
  animation-duration: 18s;
}
@keyframes drift {
  from { transform: translate(0, 0) scale(1); }
  to   { transform: translate(60px, 40px) scale(1.08); }
}

/* ─── NAV ──────────────────────────────────────────────────── */
nav {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 100;
  padding: 0 24px;
  transition: background .3s, border-color .3s;
}
nav.scrolled {
  background: rgba(6,6,18,.85);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--border);
}
.nav-inner {
  max-width: 1120px;
  margin: 0 auto;
  height: 68px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.logo {
  font-size: 20px;
  font-weight: 800;
  letter-spacing: -.5px;
  text-decoration: none;
  color: #fff;
}
.logo span { color: var(--green); }

.nav-links {
  display: flex;
  align-items: center;
  gap: 36px;
  list-style: none;
}
.nav-links a {
  font-size: 14px;
  font-weight: 500;
  color: var(--text-muted);
  text-decoration: none;
  transition: color .2s;
}
.nav-links a:hover { color: #fff; }

.nav-cta { display: flex; align-items: center; gap: 12px; }

.hamburger {
  display: none;
  flex-direction: column;
  gap: 5px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 4px;
}
.hamburger span {
  width: 22px; height: 2px;
  background: var(--text-muted);
  border-radius: 2px;
  transition: all .3s;
  display: block;
}
.hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px,5px); }
.hamburger.open span:nth-child(2) { opacity: 0; }
.hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px,-5px); }

.mobile-menu {
  display: none;
  position: fixed;
  top: 68px; left: 0; right: 0;
  background: rgba(6,6,18,.97);
  backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--border);
  padding: 20px 24px 28px;
  flex-direction: column;
  gap: 4px;
  z-index: 99;
}
.mobile-menu.open { display: flex; }
.mobile-menu a {
  color: var(--text-muted);
  text-decoration: none;
  font-size: 16px;
  font-weight: 500;
  padding: 12px 0;
  border-bottom: 1px solid var(--border);
  transition: color .2s;
}
.mobile-menu a:hover { color: #fff; }
.mobile-menu a:last-child { border-bottom: none; }

/* ─── HERO ─────────────────────────────────────────────────── */
#hero {
  position: relative;
  z-index: 1;
  min-height: 100vh;
  display: flex;
  align-items: center;
  padding: 120px 0 80px;
}

.hero-content { text-align: center; max-width: 820px; margin: 0 auto; }

.hero-content .tag { margin-bottom: 28px; }

.hero-content h1 {
  font-size: clamp(40px, 7vw, 80px);
  font-weight: 900;
  line-height: 1.05;
  letter-spacing: -2px;
  margin-bottom: 24px;
}

.hero-content p {
  font-size: clamp(16px, 2vw, 20px);
  color: var(--text-muted);
  max-width: 560px;
  margin: 0 auto 40px;
  line-height: 1.7;
}

.hero-actions {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  flex-wrap: wrap;
}

.hero-stat-strip {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 40px;
  margin-top: 72px;
  flex-wrap: wrap;
}
.hero-stat { text-align: center; }
.hero-stat strong {
  display: block;
  font-size: 30px;
  font-weight: 800;
  color: #fff;
  letter-spacing: -1px;
}
.hero-stat span {
  font-size: 13px;
  color: var(--text-dim);
  font-weight: 500;
}
.hero-stat-div {
  width: 1px; height: 36px;
  background: var(--border);
}

/* dashboard preview */
.hero-preview {
  position: relative;
  z-index: 1;
  margin-top: 80px;
  max-width: 900px;
  margin-left: auto;
  margin-right: auto;
}
.hero-preview-inner {
  background: rgba(255,255,255,.03);
  border: 1px solid var(--border);
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 40px 120px rgba(0,0,0,.6), 0 0 0 1px var(--border);
}
.preview-bar {
  background: rgba(255,255,255,.04);
  border-bottom: 1px solid var(--border);
  padding: 12px 20px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.dot { width: 12px; height: 12px; border-radius: 50%; }
.dot-r { background: #ff5f57; }
.dot-y { background: #febc2e; }
.dot-g { background: #28c840; }
.preview-url {
  flex: 1;
  background: rgba(255,255,255,.05);
  border-radius: 6px;
  height: 28px;
  margin: 0 12px;
  display: flex;
  align-items: center;
  padding: 0 12px;
  font-size: 12px;
  color: var(--text-dim);
}
.preview-body {
  display: grid;
  grid-template-columns: 200px 1fr;
  min-height: 320px;
}
.preview-sidebar {
  background: rgba(255,255,255,.02);
  border-right: 1px solid var(--border);
  padding: 20px 16px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}
.preview-nav-item {
  padding: 8px 12px;
  border-radius: 8px;
  font-size: 12px;
  color: var(--text-dim);
  display: flex;
  align-items: center;
  gap: 8px;
}
.preview-nav-item.active {
  background: var(--green-glow);
  color: var(--green);
}
.preview-nav-dot {
  width: 8px; height: 8px;
  border-radius: 2px;
  background: currentColor;
  opacity: .7;
}
.preview-main { padding: 20px; }
.preview-kpis {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
  margin-bottom: 16px;
}
.preview-kpi {
  background: rgba(255,255,255,.04);
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: 12px;
}
.preview-kpi-label { font-size: 10px; color: var(--text-dim); margin-bottom: 4px; }
.preview-kpi-val { font-size: 18px; font-weight: 700; color: #fff; }
.preview-kpi-sub { font-size: 10px; color: var(--green); margin-top: 2px; }

.preview-chart {
  background: rgba(255,255,255,.03);
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: 14px;
  height: 120px;
  display: flex;
  align-items: flex-end;
  gap: 6px;
}
.bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; }
.bar {
  width: 100%;
  border-radius: 4px 4px 0 0;
  background: linear-gradient(to top, var(--green-dim), var(--green));
  opacity: .7;
  transition: height .8s ease;
}
.bar-label { font-size: 9px; color: var(--text-dim); }

/* ─── SECTIONS COMMON ──────────────────────────────────────── */
section { position: relative; z-index: 1; padding: 100px 0; }

.section-header { text-align: center; margin-bottom: 64px; }
.section-header .tag { margin-bottom: 20px; }
.section-header h2 {
  font-size: clamp(28px, 4vw, 48px);
  font-weight: 800;
  letter-spacing: -1.5px;
  line-height: 1.1;
  margin-bottom: 16px;
}
.section-header p {
  font-size: 17px;
  color: var(--text-muted);
  max-width: 520px;
  margin: 0 auto;
  line-height: 1.7;
}

/* ─── FEATURES ─────────────────────────────────────────────── */
#features { background: var(--bg-2); }

.features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}

.feature-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 32px;
  transition: border-color .25s, background .25s, transform .25s;
  position: relative;
  overflow: hidden;
}
.feature-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--green), transparent);
  opacity: 0;
  transition: opacity .3s;
}
.feature-card:hover {
  border-color: rgba(34,197,94,.25);
  background: var(--surface-hov);
  transform: translateY(-4px);
}
.feature-card:hover::before { opacity: 1; }

.feature-icon {
  width: 48px; height: 48px;
  border-radius: 12px;
  background: var(--green-glow);
  border: 1px solid rgba(34,197,94,.2);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 20px;
  font-size: 22px;
}
.feature-card h3 {
  font-size: 18px;
  font-weight: 700;
  margin-bottom: 10px;
  letter-spacing: -.3px;
}
.feature-card p {
  font-size: 14px;
  color: var(--text-muted);
  line-height: 1.7;
}

/* ─── ABOUT ────────────────────────────────────────────────── */
#about .about-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 80px;
  align-items: center;
}
.about-text .tag { margin-bottom: 20px; }
.about-text h2 {
  font-size: clamp(28px, 4vw, 44px);
  font-weight: 800;
  letter-spacing: -1.5px;
  line-height: 1.1;
  margin-bottom: 20px;
}
.about-text p {
  font-size: 16px;
  color: var(--text-muted);
  line-height: 1.8;
  margin-bottom: 16px;
}
.about-list { list-style: none; margin-top: 28px; display: flex; flex-direction: column; gap: 12px; }
.about-list li {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 15px;
  color: var(--text-muted);
}
.about-list li::before {
  content: '';
  width: 18px; height: 18px;
  border-radius: 50%;
  background: var(--green-glow);
  border: 1.5px solid var(--green);
  flex-shrink: 0;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2322c55e' stroke-width='2.5'%3E%3Cpath d='M20 6L9 17l-5-5'/%3E%3C/svg%3E");
  background-size: 12px;
  background-position: center;
  background-repeat: no-repeat;
}

.about-visual {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
}
.about-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 24px;
  transition: border-color .25s;
}
.about-card:hover { border-color: rgba(34,197,94,.25); }
.about-card:nth-child(2) { margin-top: 28px; }
.about-card:nth-child(4) { margin-top: -28px; }
.about-card-num {
  font-size: 36px;
  font-weight: 900;
  color: var(--green);
  letter-spacing: -2px;
  margin-bottom: 4px;
}
.about-card-label { font-size: 13px; color: var(--text-muted); }

/* ─── TESTIMONIALS ─────────────────────────────────────────── */
#testimonials { background: var(--bg-2); }

.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}
.testimonial {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 28px;
  transition: transform .25s, border-color .25s;
}
.testimonial:hover { transform: translateY(-4px); border-color: rgba(34,197,94,.2); }

.stars { color: #facc15; font-size: 14px; margin-bottom: 16px; letter-spacing: 2px; }
.testimonial blockquote {
  font-size: 15px;
  color: var(--text-muted);
  line-height: 1.7;
  font-style: italic;
  margin-bottom: 20px;
}
.testimonial-author { display: flex; align-items: center; gap: 12px; }
.author-avatar {
  width: 40px; height: 40px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--green-dim), #0f766e);
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 15px;
  color: #fff;
  flex-shrink: 0;
}
.author-name { font-size: 14px; font-weight: 600; }
.author-role { font-size: 12px; color: var(--text-dim); }

/* ─── CONTACT ──────────────────────────────────────────────── */
#contact .contact-grid {
  display: grid;
  grid-template-columns: 1fr 1.2fr;
  gap: 72px;
  align-items: start;
}
.contact-info .tag { margin-bottom: 20px; }
.contact-info h2 {
  font-size: clamp(26px, 3.5vw, 40px);
  font-weight: 800;
  letter-spacing: -1.2px;
  margin-bottom: 16px;
}
.contact-info p {
  font-size: 16px;
  color: var(--text-muted);
  line-height: 1.7;
  margin-bottom: 32px;
}
.contact-details { display: flex; flex-direction: column; gap: 16px; }
.contact-item {
  display: flex;
  align-items: center;
  gap: 14px;
  font-size: 14px;
  color: var(--text-muted);
}
.contact-item-icon {
  width: 38px; height: 38px;
  border-radius: 10px;
  background: var(--green-glow);
  border: 1px solid rgba(34,197,94,.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
  flex-shrink: 0;
}

.contact-form {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 36px;
}
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px; }
.form-group label { font-size: 13px; font-weight: 500; color: var(--text-muted); }
.form-group input,
.form-group select,
.form-group textarea {
  background: rgba(255,255,255,.04);
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 12px 16px;
  font-size: 14px;
  color: var(--text);
  font-family: inherit;
  outline: none;
  transition: border-color .2s, background .2s;
  resize: none;
}
.form-group input::placeholder,
.form-group textarea::placeholder { color: var(--text-dim); }
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  border-color: var(--green);
  background: rgba(34,197,94,.04);
}
.form-group select { cursor: pointer; }
.form-group select option { background: #1e293b; }

.form-submit {
  width: 100%;
  padding: 14px;
  background: var(--green);
  color: #fff;
  font-size: 15px;
  font-weight: 600;
  border: none;
  border-radius: var(--radius-sm);
  cursor: pointer;
  transition: background .2s, transform .2s, box-shadow .2s;
  font-family: inherit;
  margin-top: 4px;
}
.form-submit:hover {
  background: var(--green-dim);
  transform: translateY(-1px);
  box-shadow: 0 8px 24px var(--green-glow);
}

.form-success {
  display: none;
  text-align: center;
  padding: 20px;
}
.form-success-icon {
  font-size: 48px;
  margin-bottom: 12px;
}
.form-success h3 { font-size: 20px; font-weight: 700; margin-bottom: 8px; }
.form-success p { font-size: 14px; color: var(--text-muted); }

/* ─── CTA BANNER ───────────────────────────────────────────── */
#cta {
  padding: 80px 0;
  text-align: center;
}
.cta-card {
  background: linear-gradient(135deg, rgba(34,197,94,.08) 0%, rgba(34,197,94,.03) 100%);
  border: 1px solid rgba(34,197,94,.15);
  border-radius: 24px;
  padding: 64px 40px;
  max-width: 780px;
  margin: 0 auto;
  position: relative;
  overflow: hidden;
}
.cta-card::before {
  content: '';
  position: absolute;
  top: -80px; right: -80px;
  width: 300px; height: 300px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(34,197,94,.12) 0%, transparent 70%);
}
.cta-card h2 {
  font-size: clamp(26px, 4vw, 44px);
  font-weight: 800;
  letter-spacing: -1.5px;
  margin-bottom: 16px;
}
.cta-card p {
  font-size: 17px;
  color: var(--text-muted);
  margin-bottom: 36px;
}
.cta-actions { display: flex; align-items: center; justify-content: center; gap: 14px; flex-wrap: wrap; }

/* ─── FOOTER ───────────────────────────────────────────────── */
footer {
  position: relative;
  z-index: 1;
  border-top: 1px solid var(--border);
  padding: 60px 0 36px;
}
.footer-grid {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr;
  gap: 48px;
  margin-bottom: 48px;
}
.footer-brand p {
  font-size: 14px;
  color: var(--text-dim);
  margin-top: 12px;
  line-height: 1.7;
  max-width: 240px;
}
.footer-col h4 {
  font-size: 13px;
  font-weight: 600;
  color: var(--text);
  margin-bottom: 16px;
  text-transform: uppercase;
  letter-spacing: .06em;
}
.footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }
.footer-col ul a {
  font-size: 14px;
  color: var(--text-dim);
  text-decoration: none;
  transition: color .2s;
}
.footer-col ul a:hover { color: var(--text); }

.footer-bottom {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-top: 24px;
  border-top: 1px solid var(--border);
  font-size: 13px;
  color: var(--text-dim);
  flex-wrap: wrap;
  gap: 12px;
}
.footer-bottom-links { display: flex; gap: 20px; }
.footer-bottom-links a { color: var(--text-dim); text-decoration: none; transition: color .2s; }
.footer-bottom-links a:hover { color: var(--text); }

/* ─── ANIMATIONS ───────────────────────────────────────────── */
.reveal {
  opacity: 0;
  transform: translateY(30px);
  transition: opacity .65s ease, transform .65s ease;
}
.reveal.visible {
  opacity: 1;
  transform: none;
}
.reveal-delay-1 { transition-delay: .1s; }
.reveal-delay-2 { transition-delay: .2s; }
.reveal-delay-3 { transition-delay: .3s; }
.reveal-delay-4 { transition-delay: .4s; }
.reveal-delay-5 { transition-delay: .5s; }

/* ─── CHATBOT ──────────────────────────────────────────────── */
.chat-fab {
  position: fixed;
  bottom: 28px; right: 28px;
  z-index: 999;
  width: 60px; height: 60px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--green-dim), var(--green));
  border: none;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  box-shadow: 0 4px 24px var(--green-glow), 0 0 0 0 rgba(34,197,94,.4);
  transition: transform .2s, box-shadow .2s;
  animation: fab-pulse 2.8s ease infinite;
}
.chat-fab:hover { transform: scale(1.1); }
.chat-fab svg { width: 26px; height: 26px; color: #fff; transition: opacity .2s; }
.chat-fab .icon-open  { display: block; }
.chat-fab .icon-close { display: none; }
.chat-fab.open .icon-open  { display: none; }
.chat-fab.open .icon-close { display: block; }

@keyframes fab-pulse {
  0%,100% { box-shadow: 0 4px 24px var(--green-glow), 0 0 0 0 rgba(34,197,94,.4); }
  60%      { box-shadow: 0 4px 24px var(--green-glow), 0 0 0 12px rgba(34,197,94,0); }
}

.chat-badge {
  position: absolute;
  top: -2px; right: -2px;
  width: 18px; height: 18px;
  background: #ef4444;
  border-radius: 50%;
  font-size: 11px;
  font-weight: 700;
  color: #fff;
  display: flex; align-items: center; justify-content: center;
  border: 2px solid var(--bg);
  transition: transform .3s;
}
.chat-fab.open .chat-badge { transform: scale(0); }

.chat-window {
  position: fixed;
  bottom: 104px; right: 28px;
  z-index: 998;
  width: 370px;
  max-height: 560px;
  background: var(--bg-2);
  border: 1px solid var(--border);
  border-radius: 20px;
  box-shadow: 0 24px 80px rgba(0,0,0,.6);
  display: flex; flex-direction: column;
  overflow: hidden;
  transform-origin: bottom right;
  transform: scale(.85) translateY(20px);
  opacity: 0;
  pointer-events: none;
  transition: transform .25s cubic-bezier(.34,1.56,.64,1), opacity .2s ease;
}
.chat-window.open {
  transform: scale(1) translateY(0);
  opacity: 1;
  pointer-events: all;
}

.chat-header {
  padding: 16px 18px;
  background: linear-gradient(135deg, rgba(34,197,94,.12), rgba(34,197,94,.05));
  border-bottom: 1px solid var(--border);
  display: flex; align-items: center; gap: 12px;
}
.chat-avatar {
  width: 38px; height: 38px;
  border-radius: 50%;
  background: var(--green);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px;
  flex-shrink: 0;
  position: relative;
}
.chat-avatar::after {
  content: '';
  position: absolute;
  bottom: 1px; right: 1px;
  width: 9px; height: 9px;
  background: #4ade80;
  border: 2px solid var(--bg-2);
  border-radius: 50%;
}
.chat-header-info h4 { font-size: 14px; font-weight: 700; }
.chat-header-info p  { font-size: 12px; color: var(--green); }

.chat-messages {
  flex: 1;
  overflow-y: auto;
  padding: 16px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  scroll-behavior: smooth;
}
.chat-messages::-webkit-scrollbar { width: 4px; }
.chat-messages::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }

.msg {
  display: flex;
  gap: 8px;
  align-items: flex-end;
  animation: msg-in .25s ease;
}
@keyframes msg-in {
  from { opacity: 0; transform: translateY(8px); }
  to   { opacity: 1; transform: none; }
}
.msg.user { flex-direction: row-reverse; }

.msg-avatar {
  width: 28px; height: 28px;
  border-radius: 50%;
  background: var(--green);
  font-size: 12px;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.msg.user .msg-avatar { background: #334155; }

.msg-bubble {
  max-width: 78%;
  padding: 10px 14px;
  border-radius: 16px;
  font-size: 13.5px;
  line-height: 1.55;
}
.msg.bot  .msg-bubble {
  background: rgba(255,255,255,.06);
  border: 1px solid var(--border);
  border-bottom-left-radius: 4px;
  color: var(--text);
}
.msg.user .msg-bubble {
  background: var(--green);
  color: #fff;
  border-bottom-right-radius: 4px;
}

.typing-indicator {
  display: flex;
  gap: 4px;
  padding: 10px 14px;
  background: rgba(255,255,255,.06);
  border: 1px solid var(--border);
  border-radius: 16px;
  border-bottom-left-radius: 4px;
  width: fit-content;
}
.typing-dot {
  width: 7px; height: 7px;
  background: var(--text-dim);
  border-radius: 50%;
  animation: typing 1.2s ease infinite;
}
.typing-dot:nth-child(2) { animation-delay: .2s; }
.typing-dot:nth-child(3) { animation-delay: .4s; }
@keyframes typing {
  0%,60%,100% { transform: translateY(0); opacity:.4; }
  30%          { transform: translateY(-5px); opacity:1; }
}

.chat-quick-replies {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  padding: 0 16px 12px;
}
.qr-btn {
  padding: 6px 12px;
  border-radius: 999px;
  border: 1px solid var(--border);
  background: rgba(255,255,255,.04);
  color: var(--text-muted);
  font-size: 12px;
  cursor: pointer;
  transition: border-color .2s, color .2s, background .2s;
  font-family: inherit;
  white-space: nowrap;
}
.qr-btn:hover {
  border-color: var(--green);
  color: var(--green);
  background: var(--green-glow);
}

.chat-input-row {
  display: flex;
  gap: 8px;
  padding: 12px 14px 14px;
  border-top: 1px solid var(--border);
}
.chat-input {
  flex: 1;
  background: rgba(255,255,255,.05);
  border: 1px solid var(--border);
  border-radius: 10px;
  padding: 10px 14px;
  font-size: 13px;
  color: var(--text);
  font-family: inherit;
  outline: none;
  transition: border-color .2s;
  resize: none;
}
.chat-input::placeholder { color: var(--text-dim); }
.chat-input:focus { border-color: var(--green); }
.chat-send {
  width: 38px; height: 38px;
  border-radius: 10px;
  background: var(--green);
  border: none;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
  transition: background .2s, transform .15s;
  align-self: flex-end;
}
.chat-send:hover { background: var(--green-dim); transform: scale(1.05); }
.chat-send svg { width: 16px; height: 16px; color: #fff; }

@media (max-width: 480px) {
  .chat-window { right: 12px; left: 12px; width: auto; bottom: 96px; }
  .chat-fab    { bottom: 20px; right: 20px; }
}

/* ─── RESPONSIVE ───────────────────────────────────────────── */
@media (max-width: 1024px) {
  .features-grid { grid-template-columns: 1fr 1fr; }
  .testimonials-grid { grid-template-columns: 1fr 1fr; }
  .footer-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 768px) {
  .nav-links, .nav-cta { display: none; }
  .hamburger { display: flex; }

  .hero-content h1 { letter-spacing: -1px; }
  .hero-preview-inner .preview-body { grid-template-columns: 1fr; }
  .preview-sidebar { display: none; }
  .preview-kpis { grid-template-columns: 1fr 1fr; }

  .features-grid { grid-template-columns: 1fr; }
  .about-grid { grid-template-columns: 1fr; gap: 48px; }
  .about-visual { display: none; }
  .testimonials-grid { grid-template-columns: 1fr; }
  .contact-grid { grid-template-columns: 1fr; gap: 48px; }
  .form-row { grid-template-columns: 1fr; }
  .footer-grid { grid-template-columns: 1fr 1fr; }

  .hero-stat-div { display: none; }
  .hero-stat-strip { gap: 24px; }
}

@media (max-width: 480px) {
  section { padding: 72px 0; }
  .footer-grid { grid-template-columns: 1fr; }
}

/* ─── CLASSES GRID ─────────────────────────────────────── */
#clases { background: var(--bg); }
.classes-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}
@media (max-width: 900px) { .classes-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 560px) { .classes-grid { grid-template-columns: 1fr; } }

.class-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 14px;
  transition: border-color .25s, transform .25s;
  position: relative;
  overflow: hidden;
}
.class-card:hover { border-color: rgba(34,197,94,.3); transform: translateY(-4px); }
.class-card-header { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
.class-card-title { font-size: 16px; font-weight: 700; line-height: 1.3; }
.class-price {
  font-size: 18px; font-weight: 800;
  color: var(--green);
  white-space: nowrap;
}
.class-price.free { font-size: 14px; color: var(--text-muted); font-weight: 600; }
.class-meta { font-size: 13px; color: var(--text-muted); display: flex; flex-direction: column; gap: 5px; }
.class-meta span { display: flex; align-items: center; gap: 6px; }
.class-trainer { font-size: 12px; color: var(--text-dim); }
.class-badge {
  display: inline-flex; align-items: center; gap: 4px;
  font-size: 11px; font-weight: 600;
  background: var(--green-glow); color: var(--green);
  border: 1px solid rgba(34,197,94,.2);
  padding: 3px 10px; border-radius: 999px;
  width: fit-content;
}
.class-cta {
  margin-top: auto;
  display: block;
  text-align: center;
  padding: 10px 0;
  border-radius: 10px;
  font-size: 13px; font-weight: 600;
  background: var(--green-glow);
  color: var(--green);
  border: 1px solid rgba(34,197,94,.25);
  text-decoration: none;
  transition: background .2s, color .2s;
}
.class-cta:hover { background: var(--green); color: #fff; }
</style>
</head>
<body>

<!-- Mesh background -->
<div class="bg-mesh"></div>

<!-- ─── NAV ──────────────────────────────────────────────── -->
<nav id="navbar">
  <div class="nav-inner">
    <a href="#" class="logo">Gym<span>Manager</span></a>

    <ul class="nav-links">
      <li><a href="#features">Funcionalidades</a></li>
      <li><a href="#clases">Clases</a></li>
      <li><a href="#about">Nosotros</a></li>
      <li><a href="#testimonials">Clientes</a></li>
      <li><a href="#contact">Contacto</a></li>
    </ul>

    <div class="nav-cta">
      <a href="/auth/login" class="btn-ghost" style="padding:9px 20px;font-size:14px">Entrar</a>
      <a href="/auth/register" class="btn-primary" style="padding:9px 20px;font-size:14px">Empezar gratis</a>
    </div>

    <button class="hamburger" id="hamburger" aria-label="Menú">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
  <a href="#features" onclick="closeMobile()">Funcionalidades</a>
  <a href="#about" onclick="closeMobile()">Nosotros</a>
  <a href="#testimonials" onclick="closeMobile()">Clientes</a>
  <a href="#contact" onclick="closeMobile()">Contacto</a>
  <a href="/auth/login" onclick="closeMobile()">Iniciar sesión</a>
  <a href="/auth/register" onclick="closeMobile()" style="color:var(--green)">Empezar gratis →</a>
</div>

<!-- ─── HERO ──────────────────────────────────────────────── -->
<section id="hero">
  <div class="container">
    <div class="hero-content">
      <div class="tag">Nuevo — Plataforma 2026</div>
      <h1>Gestiona tu gimnasio<br><span class="gradient-text">sin complicaciones</span></h1>
      <p>La plataforma todo-en-uno para administrar clases, reservas, miembros y pagos. Simple, rápido y siempre disponible.</p>
      <div class="hero-actions">
        <a href="/auth/register" class="btn-primary">
          Empezar gratis
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
        </a>
        <a href="#features" class="btn-ghost">Ver funcionalidades</a>
      </div>

      <div class="hero-stat-strip">
        <div class="hero-stat">
          <strong id="counter-gyms">0</strong>
          <span>Gimnasios activos</span>
        </div>
        <div class="hero-stat-div"></div>
        <div class="hero-stat">
          <strong id="counter-members">0</strong>
          <span>Miembros registrados</span>
        </div>
        <div class="hero-stat-div"></div>
        <div class="hero-stat">
          <strong id="counter-reservations">0</strong>
          <span>Reservas gestionadas</span>
        </div>
        <div class="hero-stat-div"></div>
        <div class="hero-stat">
          <strong>99.9%</strong>
          <span>Uptime garantizado</span>
        </div>
      </div>
    </div>

    <!-- Dashboard preview -->
    <div class="hero-preview reveal">
      <div class="hero-preview-inner">
        <div class="preview-bar">
          <div class="dot dot-r"></div>
          <div class="dot dot-y"></div>
          <div class="dot dot-g"></div>
          <div class="preview-url">localhost:8080/dashboard</div>
        </div>
        <div class="preview-body">
          <div class="preview-sidebar">
            <div class="preview-nav-item active"><div class="preview-nav-dot"></div> Dashboard</div>
            <div class="preview-nav-item"><div class="preview-nav-dot"></div> Clases</div>
            <div class="preview-nav-item"><div class="preview-nav-dot"></div> Reservas</div>
            <div class="preview-nav-item"><div class="preview-nav-dot"></div> Usuarios</div>
          </div>
          <div class="preview-main">
            <div class="preview-kpis">
              <div class="preview-kpi">
                <div class="preview-kpi-label">Usuarios</div>
                <div class="preview-kpi-val">248</div>
                <div class="preview-kpi-sub">↑ +12%</div>
              </div>
              <div class="preview-kpi">
                <div class="preview-kpi-label">Clases</div>
                <div class="preview-kpi-val">34</div>
                <div class="preview-kpi-sub">↑ +5%</div>
              </div>
              <div class="preview-kpi">
                <div class="preview-kpi-label">Reservas</div>
                <div class="preview-kpi-val">1,204</div>
                <div class="preview-kpi-sub">↑ +18%</div>
              </div>
              <div class="preview-kpi">
                <div class="preview-kpi-label">Ingresos</div>
                <div class="preview-kpi-val">€8.4k</div>
                <div class="preview-kpi-sub">↑ +9%</div>
              </div>
            </div>
            <div class="preview-chart" id="previewChart">
              <!-- bars injected by JS -->
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ─── FEATURES ──────────────────────────────────────────── -->
<section id="features">
  <div class="container">
    <div class="section-header reveal">
      <div class="tag">Funcionalidades</div>
      <h2>Todo lo que tu gimnasio<br><span class="gradient-text">necesita</span></h2>
      <p>Desde la gestión de clases hasta los pagos — una sola plataforma para todo tu equipo.</p>
    </div>

    <div class="features-grid">
      <?php
      $features = [
        ['⚡', 'Reservas en tiempo real', 'Los clientes reservan su plaza en segundos. El sistema valida la disponibilidad automáticamente y evita duplicados.'],
        ['👥', 'Gestión de miembros', 'Administra usuarios con diferentes roles: administrador, entrenador y cliente, cada uno con su panel personalizado.'],
        ['📅', 'Programación de clases', 'Crea y edita clases con horario, entrenador asignado, capacidad máxima y localización de forma intuitiva.'],
        ['💳', 'Control de pagos', 'Registra y visualiza el historial de pagos de cada miembro. Analiza ingresos por período con gráficas claras.'],
        ['🔒', 'Seguridad avanzada', 'Contraseñas con bcrypt, tokens CSRF, consultas parametrizadas y protección XSS en cada capa de la aplicación.'],
        ['📊', 'Dashboard analítico', 'Métricas clave en tiempo real: ocupación de clases, evolución de reservas, distribución de roles y actividad reciente.'],
      ];
      ?>
      <?php foreach ($features as $i => [$icon, $title, $desc]): ?>
      <div class="feature-card reveal reveal-delay-<?= ($i % 3) + 1 ?>">
        <div class="feature-icon"><?= $icon ?></div>
        <h3><?= $title ?></h3>
        <p><?= $desc ?></p>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<!-- ─── CLASES ──────────────────────────────────────────── -->
<section id="clases">
  <div class="container">
    <div class="section-header reveal">
      <div class="tag">Próximas clases</div>
      <h2>Elige tu clase,<br><span class="gradient-text">empieza hoy</span></h2>
      <p>Reserva online en segundos. Plazas limitadas por sesión.</p>
    </div>

    <?php if (!empty($landingClasses)): ?>
    <div class="classes-grid">
      <?php foreach ($landingClasses as $i => $c):
            $isPaid  = (float)$c['price'] > 0;
            $dateStr = date('d M · H:i', strtotime($c['schedule']));
      ?>
      <div class="class-card reveal reveal-delay-<?= ($i % 3) + 1 ?>">
        <div class="class-card-header">
          <div class="class-card-title"><?= htmlspecialchars($c['class_name']) ?></div>
          <?php if ($isPaid): ?>
            <div class="class-price">€<?= number_format((float)$c['price'], 2) ?></div>
          <?php else: ?>
            <div class="class-price free">Gratis</div>
          <?php endif ?>
        </div>

        <div class="class-meta">
          <span>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <?= $dateStr ?>
          </span>
          <span>
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <?= (int)$c['duration_minutes'] ?> min · <?= htmlspecialchars($c['location']) ?>
          </span>
        </div>

        <div class="class-trainer">
          🏋️ <?= htmlspecialchars($c['trainer_name']) ?>
        </div>

        <?php if ((int)$c['available_spots'] > 0): ?>
          <div class="class-badge">
            <span style="width:6px;height:6px;background:var(--green);border-radius:50%;animation:blink 1.8s ease infinite"></span>
            <?= (int)$c['available_spots'] ?> plazas disponibles
          </div>
        <?php else: ?>
          <div class="class-badge" style="background:rgba(239,68,68,.1);color:#f87171;border-color:rgba(239,68,68,.2)">
            Completa
          </div>
        <?php endif ?>

        <a href="/auth/login" class="class-cta">
          <?= $isPaid ? 'Reservar · €' . number_format((float)$c['price'], 2) : 'Reservar gratis' ?>
        </a>
      </div>
      <?php endforeach ?>
    </div>
    <?php else: ?>
    <p style="text-align:center;color:var(--text-muted);padding:40px 0">
      Próximas clases disponibles próximamente.
    </p>
    <?php endif ?>

    <div style="text-align:center;margin-top:40px">
      <a href="/auth/register" class="btn-primary">Ver todas las clases →</a>
    </div>
  </div>
</section>

<!-- ─── ABOUT ─────────────────────────────────────────────── -->
<section id="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-text reveal">
        <div class="tag">Sobre el Gym</div>
        <h2>Construido con<br><span class="gradient-text">tecnología real</span></h2>
        <p>GymManager es un gimnasio moderno que ofrece entrenamiento de fuerza, cardio y clases dirigidas, </p>
        <p>con planes personalizados y seguimiento del progreso de los usuarios.</p>
        <ul class="about-list">
          <li>Entrenamiento de fuerza y musculación</li>
          <li>Programas de pérdida de peso</li>
          <li>Planes personalizados de fitness</li>
          <li>Control de asistencia al gimnasio</li>
        </ul>
      </div>
      <div class="about-visual reveal reveal-delay-2">
        <div class="about-card">
          <div class="about-card-num">+100</div>
          <div class="about-card-label">Entrenadores</div>
        </div>
        <div class="about-card">
          <div class="about-card-num">+5</div>
          <div class="about-card-label">Tipos de clases dirigidas con planificación semanal</div>
        </div>
        <div class="about-card">
          <div class="about-card-num">100%</div>
          <div class="about-card-label">Seguimiento de progreso de usuarios</div>
        </div>
        <div class="about-card">
          <div class="about-card-num">100%</div>
          <div class="about-card-label">Planes personalizados de fitness</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ─── TESTIMONIALS ─────────────────────────────────────────── -->
<section id="testimonials">
  <div class="container">
    <div class="section-header reveal">
      <div class="tag">Testimonios</div>
      <h2>Lo que dicen<br><span class="gradient-text">nuestros clientes</span></h2>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial reveal reveal-delay-1">
        <div class="stars">★★★★★</div>
        <blockquote>"Desde que usamos GymManager, la gestión de reservas es completamente automática. El panel de administración es increíblemente claro."</blockquote>
        <div class="testimonial-author">
          <div class="author-avatar">M</div>
          <div>
            <div class="author-name">María González</div>
            <div class="author-role">Directora, FitLife Madrid</div>
          </div>
        </div>
      </div>
      <div class="testimonial reveal reveal-delay-2">
        <div class="stars">★★★★★</div>
        <blockquote>"El control de roles es perfecto. Mis entrenadores pueden gestionar sus clases de forma independiente sin necesidad de mi intervención."</blockquote>
        <div class="testimonial-author">
          <div class="author-avatar">C</div>
          <div>
            <div class="author-name">Carlos Ruiz</div>
            <div class="author-role">Propietario, CrossFit Bilbao</div>
          </div>
        </div>
      </div>
      <div class="testimonial reveal reveal-delay-3">
        <div class="stars">★★★★★</div>
        <blockquote>"La implantación con Docker fue muy rápida. En menos de una hora teníamos todo funcionando en producción con la base de datos en AWS."</blockquote>
        <div class="testimonial-author">
          <div class="author-avatar">A</div>
          <div>
            <div class="author-name">Ana Martínez</div>
            <div class="author-role">CTO, GymChain Barcelona</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ─── CONTACT ───────────────────────────────────────────── -->
<section id="contact">
  <div class="container">
    <div class="contact-grid">
      <div class="contact-info reveal">
        <div class="tag">Contacto</div>
        <h2>¿Listo para<br><span class="gradient-text">empezar?</span></h2>
        <p>Cuéntanos sobre tu gimnasio y te ayudamos a poner en marcha GymManager en menos de 24 horas.</p>
        <div class="contact-details">
          <div class="contact-item">
            <div class="contact-item-icon">📧</div>
            <span>hola@gymmanager.com</span>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">📍</div>
            <span>Bilbao, Pais Vasco</span>
          </div>
          <div class="contact-item">
            <div class="contact-item-icon">⏰</div>
            <span>Respuesta en menos de 24h</span>
          </div>
        </div>
      </div>

      <div class="contact-form reveal reveal-delay-2" id="contactFormWrap">
        <form id="contactForm">
          <div class="form-row">
            <div class="form-group">
              <label for="fname">Nombre *</label>
              <input type="text" id="fname" placeholder="Tu nombre" required>
            </div>
            <div class="form-group">
              <label for="femail">Email *</label>
              <input type="email" id="femail" placeholder="tu@email.com" required>
            </div>
          </div>
          <div class="form-group">
            <label for="fgym">Nombre del gimnasio</label>
            <input type="text" id="fgym" placeholder="Mi Gimnasio">
          </div>
          <div class="form-group">
            <label for="ftype">¿Qué necesitas?</label>
            <select id="ftype">
              <option value="">Seleccionar...</option>
              <option>Demo del sistema</option>
              <option>Información de precios</option>
              <option>Soporte técnico</option>
              <option>Otro</option>
            </select>
          </div>
          <div class="form-group">
            <label for="fmsg">Mensaje *</label>
            <textarea id="fmsg" rows="4" placeholder="Cuéntanos sobre tu proyecto..." required></textarea>
          </div>
          <button type="submit" class="form-submit">
            Enviar mensaje →
          </button>
        </form>
        <div class="form-success" id="formSuccess">
          <div class="form-success-icon">✅</div>
          <h3>¡Mensaje enviado!</h3>
          <p>Te contactaremos en menos de 24 horas.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ─── CTA BANNER ────────────────────────────────────────── -->
<section id="cta">
  <div class="container">
    <div class="cta-card reveal">
      <h2>Empieza hoy <span class="gradient-text">sin coste</span></h2>
      <p>Sin tarjeta de crédito. Sin límite de tiempo. Configura tu gimnasio en minutos.</p>
      <div class="cta-actions">
        <a href="/auth/register" class="btn-primary">
          Crear cuenta gratis
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
        </a>
        <button onclick="openChat()" class="btn-ghost">
          <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
          </svg>
          Hablar con un experto
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ─── FOOTER ────────────────────────────────────────────── -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="#" class="logo">Gym<span>Manager</span></a>
        <p>La plataforma moderna para la gestión integral de gimnasios. Simple, segura y escalable.</p>
      </div>
      <div class="footer-col">
        <h4>Producto</h4>
        <ul>
          <li><a href="#features">Funcionalidades</a></li>
          <li><a href="/auth/register">Registrarse</a></li>
          <li><a href="/auth/login">Acceder</a></li>
          <li><a href="/dashboard">Dashboard</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Proyecto</h4>
        <ul>
          <li><a href="#about">Sobre el proyecto</a></li>
          <li><a href="#testimonials">Casos de uso</a></li>
          <li><a href="#contact">Contacto</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Tecnologías</h4>
        <ul>
          <li><a href="#">PHP 8.2</a></li>
          <li><a href="#">MySQL / AWS RDS</a></li>
          <li><a href="#">Docker</a></li>
          <li><a href="#">Tailwind CSS</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 GymManager · Proyecto MF0492_3 - CHAHOUR AYOUB</span>
      <div class="footer-bottom-links">
        <a href="#">Privacidad</a>
        <a href="#">Términos</a>
        <a href="https://github.com/ayoubchahour2001/GymManager">GitHub</a>
      </div>
    </div>
  </div>
</footer>

<!-- ─── CHATBOT WIDGET ───────────────────────────────────────── -->
<button class="chat-fab" id="chatFab" onclick="toggleChat()" aria-label="Abrir chat">
  <span class="chat-badge">1</span>
  <svg class="icon-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
  </svg>
  <svg class="icon-close" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
  </svg>
</button>

<div class="chat-window" id="chatWindow">
  <div class="chat-header">
    <div class="chat-avatar">🤖</div>
    <div class="chat-header-info">
      <h4>GymBot</h4>
      <p>● En línea ahora</p>
    </div>
  </div>

  <div class="chat-messages" id="chatMessages"></div>

  <div class="chat-quick-replies" id="quickReplies"></div>

  <div class="chat-input-row">
    <input type="text" class="chat-input" id="chatInput"
           placeholder="Escribe tu pregunta..." maxlength="300"
           onkeydown="if(event.key==='Enter')sendMessage()">
    <button class="chat-send" onclick="sendMessage()">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
      </svg>
    </button>
  </div>
</div>

<!-- ─── JAVASCRIPT ─────────────────────────────────────────── -->
<script>
// ── Navbar scroll ──────────────────────────────────────────
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 20);
}, { passive: true });

// ── Mobile menu ────────────────────────────────────────────
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');

hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('open');
  mobileMenu.classList.toggle('open');
});

function closeMobile() {
  hamburger.classList.remove('open');
  mobileMenu.classList.remove('open');
}

// ── Reveal on scroll (Intersection Observer) ───────────────
const reveals = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

reveals.forEach(el => observer.observe(el));

// ── Counter animation ──────────────────────────────────────
function animateCounter(el, target, suffix = '') {
  const duration = 1800;
  const start    = performance.now();
  const update   = (time) => {
    const progress = Math.min((time - start) / duration, 1);
    const ease     = 1 - Math.pow(1 - progress, 3);
    const value    = Math.floor(ease * target);
    el.textContent = value >= 1000
      ? (value / 1000).toFixed(1) + 'k' + suffix
      : value + suffix;
    if (progress < 1) requestAnimationFrame(update);
  };
  requestAnimationFrame(update);
}

const statsObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      animateCounter(document.getElementById('counter-gyms'),         120);
      animateCounter(document.getElementById('counter-members'),      8400);
      animateCounter(document.getElementById('counter-reservations'), 52000);
      statsObserver.disconnect();
    }
  });
}, { threshold: 0.5 });

const statsEl = document.querySelector('.hero-stat-strip');
if (statsEl) statsObserver.observe(statsEl);

// ── Dashboard preview chart ────────────────────────────────
const chartData = [55, 72, 63, 88, 78, 95, 82];
const months    = ['Ene','Feb','Mar','Abr','May','Jun','Jul'];
const chart     = document.getElementById('previewChart');

if (chart) {
  chartData.forEach((h, i) => {
    const wrap = document.createElement('div');
    wrap.className = 'bar-wrap';
    wrap.innerHTML = `
      <div class="bar" style="height:0%" data-height="${h}%"></div>
      <div class="bar-label">${months[i]}</div>`;
    chart.appendChild(wrap);
  });

  // Animate bars on load
  setTimeout(() => {
    chart.querySelectorAll('.bar').forEach(bar => {
      bar.style.height = bar.dataset.height;
    });
  }, 600);
}

// ── Contact form ───────────────────────────────────────────
const form    = document.getElementById('contactForm');
const success = document.getElementById('formSuccess');

form.addEventListener('submit', (e) => {
  e.preventDefault();
  const btn = form.querySelector('.form-submit');
  btn.textContent = 'Enviando...';
  btn.disabled = true;

  setTimeout(() => {
    form.style.display = 'none';
    success.style.display = 'block';
  }, 1200);
});

// ── Smooth scroll for anchor links ────────────────────────
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', (e) => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

// ══════════════════════════════════════════════════════════
// CHATBOT
// ══════════════════════════════════════════════════════════
const chatFab      = document.getElementById('chatFab');
const chatWindow   = document.getElementById('chatWindow');
const chatMessages = document.getElementById('chatMessages');
const chatInput    = document.getElementById('chatInput');
const quickReplies = document.getElementById('quickReplies');

let chatOpen    = false;
let botTyping   = false;
let initialized = false;

// ── Respuestas del bot ─────────────────────────────────────
const BOT_RESPONSES = [
  {
    keys: ['hola','hi','buenas','saludos','hey','ola'],
    reply: '¡Hola! 👋 Soy GymBot, el asistente de GymManager.\n\n¿En qué puedo ayudarte hoy?',
    quick: ['¿Qué es GymManager?','Ver funcionalidades','¿Cuánto cuesta?','Hablar con persona'],
  },
  {
    keys: ['que es','gymmanager','qué es','de qué','para que','para qué'],
    reply: 'GymManager es una **plataforma web completa** para gestionar tu gimnasio:\n\n• Clases y reservas en tiempo real\n• Control de miembros y roles\n• Pagos e historial\n• Panel de administración\n\nDesarrollada en PHP 8 + MySQL + Docker. 🚀',
    quick: ['¿Cómo empiezo?','Ver demo','Funcionalidades','¿Cuánto cuesta?'],
  },
  {
    keys: ['precio','costo','coste','cuanto cuesta','cuánto cuesta','gratis','pago','plan'],
    reply: '💚 GymManager es **completamente gratuito** en esta fase.\n\nPuedes registrarte ahora sin tarjeta de crédito y tener tu gimnasio operativo en minutos.',
    quick: ['Registrarme gratis','¿Qué incluye?','Hablar con experto'],
  },
  {
    keys: ['funcionalidades','caracteristicas','características','features','incluye','ofrece'],
    reply: 'Las funcionalidades principales son:\n\n⚡ Reservas en tiempo real\n👥 Gestión de miembros y roles\n📅 Programación de clases\n💳 Control de pagos\n🔒 Seguridad avanzada (CSRF, bcrypt)\n📊 Dashboard con métricas',
    quick: ['¿Cómo funciona?','Ver demo','Registrarme'],
  },
  {
    keys: ['docker','instalar','instalacion','instalación','desplegar','deploy','contenedor'],
    reply: 'Para lanzar GymManager con Docker:\n\n```\ngit clone <repo>\ncp .env.example .env\ndocker-compose up -d\n```\n\nEn menos de 2 minutos tendrás todo funcionando en `localhost:8080`. 🐳',
    quick: ['¿Y la base de datos?','¿AWS RDS?','Más ayuda técnica'],
  },
  {
    keys: ['base de datos','mysql','mariadb','aws','rds','sql','base'],
    reply: 'La base de datos es **MySQL / MariaDB**.\n\nPuedes usarla:\n• 🐳 Local con Docker (incluido en docker-compose)\n• ☁️ AWS RDS con IP pública\n\nEl schema completo en `database/schema.sql` incluye tablas, procedimientos almacenados y funciones SQL.',
    quick: ['¿Cómo configuro .env?','Docker local','Hablar con experto'],
  },
  {
    keys: ['seguridad','csrf','xss','sql injection','contraseña','bcrypt','hack'],
    reply: 'GymManager implementa seguridad en capas:\n\n🔐 **Contraseñas** con bcrypt (cost 12)\n🛡️ **CSRF tokens** en todos los formularios\n🧹 **Sanitización** de entradas con `htmlspecialchars`\n📦 **Consultas parametrizadas** (no SQL injection)\n🔄 `session_regenerate_id()` en cada login',
    quick: ['Ver código','Más funcionalidades','¿Cómo empiezo?'],
  },
  {
    keys: ['registro','registrarme','crear cuenta','cuenta','sign up','empezar'],
    reply: '¡Perfecto! 🎉 Crear tu cuenta es muy fácil:\n\n1. Haz clic en **"Empezar gratis"**\n2. Rellena nombre, email y contraseña\n3. Accedes directamente al dashboard\n\nNo necesitas tarjeta de crédito.',
    quick: ['Ir al registro','Ver el dashboard','¿Qué roles hay?'],
  },
  {
    keys: ['roles','rol','admin','entrenador','trainer','cliente','permisos','acceso'],
    reply: 'GymManager tiene **3 roles**:\n\n👑 **Admin** — Control total del sistema\n🏋️ **Entrenador** — Gestiona sus propias clases\n🙋 **Cliente** — Reserva clases y ve su perfil\n\nCada rol tiene su panel y permisos específicos.',
    quick: ['¿Cómo creo entrenadores?','Ver demo','Registrarme'],
  },
  {
    keys: ['demo','ver demo','preview','probar','prueba','ejemplo'],
    reply: 'Puedes probar la app directamente:\n\n🔗 `http://localhost:8080/auth/login`\n\n**Credenciales de demo:**\n📧 admin@gymmanager.com\n🔑 Admin1234!\n\n¡Acceso completo como administrador!',
    quick: ['Ir al login','Crear mi cuenta','Funcionalidades'],
  },
  {
    keys: ['experto','persona','humano','hablar con','soporte','ayuda','contacto','contact'],
    reply: '¡Por supuesto! 🙋 Te conectamos con nuestro equipo.\n\nPuedes escribirnos en:\n📧 hola@gymmanager.com\n\nO usa el **formulario de contacto** más abajo — respondemos en menos de 24h.',
    quick: ['Ir al formulario','Enviar email','Volver al chat'],
  },
  {
    keys: ['gracias','thank','perfecto','genial','bien','excelente','ok'],
    reply: '¡De nada! 😊 Si tienes más preguntas, aquí estaré.\n\n¿Hay algo más en lo que pueda ayudarte?',
    quick: ['¿Qué es GymManager?','Ver funcionalidades','Hablar con experto'],
  },
];

const DEFAULT_RESPONSE = {
  reply: 'Interesante pregunta 🤔 No tengo una respuesta exacta para eso, pero puedo ayudarte con:\n\n• Funcionalidades de GymManager\n• Instalación y Docker\n• Precios y registro\n• Seguridad técnica\n\n¿Sobre qué te gustaría saber más?',
  quick: ['¿Qué es GymManager?','¿Cuánto cuesta?','Docker / instalación','Hablar con experto'],
};

function getBotResponse(input) {
  const text = input.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
  for (const r of BOT_RESPONSES) {
    if (r.keys.some(k => text.includes(k))) return r;
  }
  return DEFAULT_RESPONSE;
}

// ── UI helpers ─────────────────────────────────────────────
function addMessage(text, role = 'bot') {
  const msg = document.createElement('div');
  msg.className = `msg ${role}`;
  const avatar = document.createElement('div');
  avatar.className = 'msg-avatar';
  avatar.textContent = role === 'bot' ? '🤖' : '👤';
  const bubble = document.createElement('div');
  bubble.className = 'msg-bubble';
  // Bold markdown simulation **text**
  bubble.innerHTML = text
    .replace(/\n/g, '<br>')
    .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
  msg.appendChild(avatar);
  msg.appendChild(bubble);
  chatMessages.appendChild(msg);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

function showTyping() {
  const typing = document.createElement('div');
  typing.className = 'msg bot';
  typing.id = 'typing';
  typing.innerHTML = `
    <div class="msg-avatar">🤖</div>
    <div class="typing-indicator">
      <div class="typing-dot"></div>
      <div class="typing-dot"></div>
      <div class="typing-dot"></div>
    </div>`;
  chatMessages.appendChild(typing);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

function removeTyping() {
  const el = document.getElementById('typing');
  if (el) el.remove();
}

function setQuickReplies(replies) {
  quickReplies.innerHTML = '';
  if (!replies?.length) return;
  replies.forEach(label => {
    const btn = document.createElement('button');
    btn.className = 'qr-btn';
    btn.textContent = label;
    btn.onclick = () => {
      handleUserMessage(label);
    };
    quickReplies.appendChild(btn);
  });
}

function handleUserMessage(text) {
  if (!text.trim() || botTyping) return;
  chatInput.value = '';
  setQuickReplies([]);
  addMessage(text, 'user');
  botTyping = true;

  // Special actions
  if (text === 'Ir al registro')    { window.location.href = '/auth/register'; return; }
  if (text === 'Ir al login')       { window.location.href = '/auth/login'; return; }
  if (text === 'Ir al formulario')  { toggleChat(); document.getElementById('contact').scrollIntoView({behavior:'smooth'}); return; }
  if (text === 'Registrarme gratis'){ window.location.href = '/auth/register'; return; }

  showTyping();
  const delay = 700 + Math.random() * 600;

  setTimeout(() => {
    removeTyping();
    const response = getBotResponse(text);
    addMessage(response.reply, 'bot');
    setQuickReplies(response.quick);
    botTyping = false;
  }, delay);
}

function sendMessage() {
  const text = chatInput.value.trim();
  if (text) handleUserMessage(text);
}

// ── Toggle / open ──────────────────────────────────────────
function toggleChat() {
  chatOpen = !chatOpen;
  chatFab.classList.toggle('open', chatOpen);
  chatWindow.classList.toggle('open', chatOpen);

  if (chatOpen && !initialized) {
    initialized = true;
    setTimeout(() => {
      addMessage('¡Hola! 👋 Soy **GymBot**, el asistente de GymManager.\n\n¿En qué puedo ayudarte hoy?');
      setQuickReplies(['¿Qué es GymManager?','Ver funcionalidades','¿Cuánto cuesta?','Hablar con experto']);
    }, 300);
  }
  if (chatOpen) chatInput.focus();
}

function openChat() {
  if (!chatOpen) toggleChat();
  if (initialized) {
    setTimeout(() => {
      addMessage('¡Hola! 👋 Estoy aquí para ayudarte. ¿Tienes alguna pregunta sobre GymManager?', 'bot');
      setQuickReplies(['Hablar con experto','¿Cuánto cuesta?','Ver demo','Registrarme']);
    }, 350);
  }
}
</script>
</body>
</html>
