<!DOCTYPE html>
<html lang="pt-AO">
<head>
<meta charset="utf-8">
<title>Skilla Admin — Visão Geral</title>
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="hz:slide-selector" content="[data-canvas-width]">
<meta name="hz:canvas-width" content="1440">
<meta name="hz:canvas-height" content="2440">
<style>
/* ============================================================
   DESIGN TOKENS — Single source of truth
   ============================================================ */
:root{
  /* Color — Semantic */
  --bg-base:#FAFAF9;
  --bg-elevated:#FFFFFF;
  --bg-overlay:rgba(10,10,10,0.32);
  --fg-primary:#0A0A0A;
  --fg-secondary:#44403C;
  --fg-muted:#78716C;
  --fg-inverse:#FAFAF9;
  --accent:#D4FF00;
  --accent-strong:#C4EB00;
  --accent-muted:rgba(212,255,0,0.12);
  --border-subtle:#E7E5E4;
  --border-focus:#D4FF00;
  --status-ok:#16A34A;
  --status-warn:#D97706;
  --status-critical:#DC2626;
  --status-neutral:#A8A29E;
  /* Elevation */
  --shadow-elev-1:0 1px 2px rgb(0 0 0 / 0.04),0 1px 3px rgb(0 0 0 / 0.06);
  --shadow-elev-2:0 4px 8px -2px rgb(0 0 0 / 0.08),0 8px 16px -4px rgb(0 0 0 / 0.08);
  --shadow-elev-3:0 12px 24px -6px rgb(0 0 0 / 0.12),0 24px 48px -12px rgb(0 0 0 / 0.12);
  /* Radius */
  --radius-sm:6px;
  --radius-md:10px;
  --radius-lg:14px;
  --radius-xl:18px;
  --radius-2xl:24px;
  /* Type scale — fluid clamp */
  --text-display:clamp(2.25rem,1.8rem+2vw,3.5rem);
  --text-h1:clamp(1.75rem,1.4rem+1.5vw,2.5rem);
  --text-h2:clamp(1.375rem,1.2rem+0.8vw,1.75rem);
  --text-h3:clamp(1.125rem,1.05rem+0.4vw,1.375rem);
  --text-body:clamp(0.9375rem,0.9rem+0.2vw,1rem);
  --text-sm:0.875rem;
  --text-xs:0.8125rem;
  /* Motion */
  --ease-out:cubic-bezier(0.23,1,0.32,1);
  --ease-in-out:cubic-bezier(0.77,0,0.175,1);
  --ease-drawer:cubic-bezier(0.32,0.72,0,1);
  --duration-fast:100ms;
  --duration-base:160ms;
  --duration-normal:200ms;
  --duration-slow:300ms;
  --duration-entrance:400ms;
  /* Spacing scale */
  --space-1:4px;
  --space-2:8px;
  --space-3:12px;
  --space-4:16px;
  --space-5:20px;
  --space-6:24px;
  --space-8:32px;
  --space-10:40px;
  --space-12:48px;
  --space-16:64px;
  /* Z-index */
  --z-base:1;
  --z-sticky:10;
  --z-drawer:40;
  --z-modal:50;
  --z-toast:60;
}

/* ============================================================
   INTER VARIABLE FONT — Single woff2, full weight+stretch range
   ============================================================ */
@font-face{
  font-family:'Inter';
  font-style:normal;
  font-weight:100 900;
  font-stretch:75% 125%;
  font-display:swap;
  src:url(https://fonts.gstatic.com/s/inter/v21/UcC73FwrK3iLTeHuS_nVMrMxCp50SjIw2bo.woff2) format('woff2');
  unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
}

/* ============================================================
   RESET & BASE
   ============================================================ */
*,::before,::after{box-sizing:border-box;margin:0;padding:0}
html{font-size:16px;-webkit-text-size-adjust:100%;scroll-behavior:smooth}
@media (prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
body{
  margin:0;
  min-height:100vh;
  background:var(--bg-base);
  color:var(--fg-primary);
  font-family:'Inter',system-ui,sans-serif;
  font-size:var(--text-body);
  line-height:1.5;
  font-variation-settings:'opsz' attr(font-size);
  text-rendering:optimizeLegibility;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit;color:inherit}
img,svg,video,canvas{display:block;max-width:100%;height:auto}
table{border-collapse:collapse}
:focus-visible{
  outline:2px solid var(--border-focus);
  outline-offset:2px;
}
::selection{background:var(--accent);color:var(--fg-primary)}

/* ============================================================
   UTILITY — Motion primitives
   ============================================================ */
@media (prefers-reduced-motion:reduce){
  *, *::before, *::after{
    animation-duration:0.01ms !important;
    animation-iteration-count:1 !important;
    transition-duration:0.01ms !important;
    scroll-behavior:auto !important;
  }
  .entrance{opacity:1 !important;transform:none !important}
}
@media (hover:hover) and (pointer:fine){
  .hover-lift:hover{transform:translateY(-1px);box-shadow:var(--shadow-elev-2)}
  .hover-slide:hover{transform:translateX(2px)}
}
.press-scale:active{transform:scale(0.97);transition:transform var(--duration-fast) var(--ease-out)}
.fade-in{
  opacity:0;
  animation:fadeIn var(--duration-entrance) var(--ease-out) forwards;
}
@keyframes fadeIn{to{opacity:1}}
.slide-up{
  opacity:0;
  transform:translateY(12px);
  animation:slideUp var(--duration-entrance) var(--ease-out) forwards;
}
@keyframes slideUp{to{opacity:1;transform:translateY(0)}}
.entrance-stagger-1{animation-delay:0ms}
.entrance-stagger-2{animation-delay:60ms}
.entrance-stagger-3{animation-delay:110ms}
.entrance-stagger-4{animation-delay:150ms}
.entrance-stagger-5{animation-delay:180ms}
.entrance-stagger-6{animation-delay:200ms}

/* ============================================================
   LAYOUT SHELL
   ============================================================ */
.app{
  container:app / inline-size;
  position:relative;
  min-height:100%;
  display:flex;
  flex-direction:column;
}
.shell{display:flex;flex:1;min-height:0}
.side{
  width:260px;
  flex:none;
  background:var(--bg-elevated);
  border-right:1px solid var(--border-subtle);
  display:flex;
  flex-direction:column;
  position:sticky;
  top:0;
  height:100vh;
  max-height:100%;
  z-index:var(--z-sticky);
  transition:width var(--duration-normal) var(--ease-out);
}
.sidein{display:flex;flex-direction:column;height:100%;max-height:100%}
.logo{
  height:64px;
  display:flex;
  align-items:center;
  gap:12px;
  padding:0 var(--space-6);
  font-size:var(--text-h3);
  font-weight:700;
  letter-spacing:-0.02em;
  border-bottom:1px solid var(--border-subtle);
  white-space:nowrap;
  overflow:hidden;
}
.logo svg{flex:none;color:var(--fg-primary)}
.logo .short{display:none}
.nav{
  flex:1;
  overflow:auto;
  padding:var(--space-4) var(--space-3);
  display:flex;
  flex-direction:column;
  gap:2px;
}
.navb{
  position:relative;
  display:flex;
  align-items:center;
  gap:var(--space-3);
  width:100%;
  height:44px;
  padding:0 var(--space-3);
  border:0;
  border-radius:var(--radius-md);
  background:transparent;
  font-size:var(--text-sm);
  font-weight:500;
  text-align:left;
  color:var(--fg-muted);
  cursor:pointer;
  transition:background var(--duration-fast) var(--ease-out),color var(--duration-fast) var(--ease-out);
}
.navb:hover{background:var(--accent-muted);color:var(--fg-primary)}
.navb:focus-visible{outline-offset:-2px}
.navb.on{
  background:var(--accent);
  color:var(--fg-primary);
  font-weight:600;
}
.navb.on .ic{color:var(--fg-primary)}
.navb .lbl{flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.navb .ic{flex:none;width:20px;height:20px;color:currentColor}
.badge{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width:20px;
  height:20px;
  padding:0 6px;
  border-radius:var(--radius-sm);
  background:var(--fg-primary);
  color:var(--accent);
  font-size:var(--text-xs);
  font-weight:600;
  line-height:1;
}
.me{
  margin-top:auto;
  display:flex;
  align-items:center;
  gap:var(--space-3);
  padding:var(--space-4);
  border-top:1px solid var(--border-subtle);
}
.av{
  width:36px;
  height:36px;
  flex:none;
  border-radius:var(--radius-md);
  background:var(--accent-muted);
  color:var(--fg-primary);
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:var(--text-sm);
  font-weight:600;
  letter-spacing:-0.01em;
}
.nm{display:flex;flex-direction:column;min-width:0}
.nm strong{font-size:var(--text-sm);font-weight:600;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.nm span{font-size:var(--text-xs);color:var(--fg-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.col{flex:1;min-width:0;display:flex;flex-direction:column}
.top{
  position:sticky;
  top:0;
  z-index:var(--z-sticky);
  height:64px;
  display:flex;
  align-items:center;
  gap:var(--space-6);
  padding:0 var(--space-8);
  background:rgba(255,255,255,0.8);
  backdrop-filter:blur(8px);
  border-bottom:1px solid var(--border-subtle);
}
.ttl{flex:1 1 0;min-width:0}
.ttl h1{font-size:var(--text-h2);font-weight:600;letter-spacing:-0.02em;line-height:1.25}
.meta{font-size:var(--text-xs);color:var(--fg-muted);margin-top:2px}
.search{
  flex:0 1 420px;
  position:relative;
  display:flex;
  align-items:center;
}
.search svg{position:absolute;left:var(--space-3);color:var(--fg-muted);pointer-events:none}
.search input{
  width:100%;
  height:40px;
  padding:0 var(--space-3) 0 44px;
  border:1px solid var(--border-subtle);
  border-radius:var(--radius-md);
  background:var(--bg-base);
  font-size:var(--text-sm);
  transition:border-color var(--duration-fast) var(--ease-out),box-shadow var(--duration-fast) var(--ease-out);
}
.search input:hover{border-color:var(--fg-muted)}
.search input:focus{
  outline:none;
  border-color:var(--border-focus);
  box-shadow:0 0 0 3px var(--accent-muted);
  background:var(--bg-elevated);
}
.search input::placeholder{color:var(--fg-muted)}
.acts{flex:0 0 auto;display:flex;align-items:center;gap:var(--space-3)}
.btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:var(--space-2);
  height:40px;
  padding:0 var(--space-5);
  border:1px solid var(--border-subtle);
  border-radius:var(--radius-md);
  background:var(--bg-elevated);
  font-size:var(--text-sm);
  font-weight:500;
  letter-spacing:-0.01em;
  white-space:nowrap;
  cursor:pointer;
  transition:background var(--duration-fast) var(--ease-out),border-color var(--duration-fast) var(--ease-out),color var(--duration-fast) var(--ease-out),transform var(--duration-fast) var(--ease-out);
}
.btn:hover{border-color:var(--fg-primary);background:var(--bg-base)}
.btn:active{transform:scale(0.97)}
.btn.dark{
  background:var(--fg-primary);
  border-color:var(--fg-primary);
  color:var(--fg-inverse);
}
.btn.dark:hover{background:#1a1a1a;border-color:#1a1a1a}
.btn.sm{height:34px;padding:0 var(--space-4);font-size:var(--text-xs)}
.icbtn{
  position:relative;
  width:40px;
  height:40px;
  padding:0;
  border:0;
  border-radius:var(--radius-md);
  background:transparent;
  display:flex;
  align-items:center;
  justify-content:center;
  color:var(--fg-muted);
  cursor:pointer;
  transition:background var(--duration-fast) var(--ease-out),color var(--duration-fast) var(--ease-out);
}
.icbtn:hover{background:var(--accent-muted);color:var(--fg-primary)}
.icbtn:active{transform:scale(0.95)}
.icbtn .ic{width:20px;height:20px}
.bell{position:absolute;top:6px;right:6px;width:6px;height:6px;border-radius:50%;background:var(--status-critical)}
.main{
  width:100%;
  max-width:1360px;
  margin:0 auto;
  padding:var(--space-8);
  display:flex;
  flex-direction:column;
  gap:var(--space-8);
}

/* ============================================================
   COMPONENTS — Section, Card, Table, KPI, Alert, Chart
   ============================================================ */
.sec{display:flex;flex-direction:column;gap:var(--space-4)}
.sec-head{display:flex;align-items:flex-end;justify-content:space-between;gap:var(--space-4);flex-wrap:wrap}
.sec h2{font-size:var(--text-h3);font-weight:600;line-height:1.3;letter-spacing:-0.01em}
.sec .meta{font-size:var(--text-sm);color:var(--fg-muted)}
.box{
  background:var(--bg-elevated);
  border:1px solid var(--border-subtle);
  border-radius:var(--radius-lg);
  overflow:hidden;
  box-shadow:var(--shadow-elev-1);
  transition:box-shadow var(--duration-normal) var(--ease-out),border-color var(--duration-normal) var(--ease-out);
}
.box:hover{box-shadow:var(--shadow-elev-2);border-color:transparent}
.scroll{overflow-x:auto}
.att{min-width:920px}
.ar{
  display:grid;
  grid-template-columns:220px minmax(0,1fr) 200px 140px 140px;
  gap:var(--space-4);
  align-items:center;
  padding:0 var(--space-5);
}
.thead{
  height:40px;
  background:var(--bg-base);
  border-bottom:1px solid var(--border-subtle);
  font-size:var(--text-xs);
  font-weight:500;
  color:var(--fg-muted);
  text-transform:uppercase;
  letter-spacing:0.04em;
}
.row{
  position:relative;
  height:72px;
  border-bottom:1px solid var(--border-subtle);
  cursor:pointer;
  transition:background var(--duration-fast) var(--ease-out),transform var(--duration-fast) var(--ease-out);
}
@media (hover:hover) and (pointer:fine){
  .row:hover{background:var(--bg-base);transform:translateX(2px)}
}
.row:last-child{border-bottom:0}
.st{
  display:inline-flex;
  align-items:center;
  gap:var(--space-2);
  font-size:var(--text-sm);
  font-weight:500;
  white-space:nowrap;
}
.st .dot{width:7px;height:7px;flex:none;border-radius:50%}
.st.bad{color:var(--status-critical);font-weight:600}
.st.ok{color:var(--status-ok);font-weight:600}
.st.warn{color:var(--status-warn);font-weight:600}
.st.neutral{color:var(--status-neutral);font-weight:600}
.t15{font-size:var(--text-body);font-weight:500}
.val{display:flex;align-items:center;gap:var(--space-2);font-size:var(--text-sm);font-weight:600;white-space:nowrap}
.val .ic{width:16px;height:16px;flex:none;color:var(--fg-muted)}
.time{font-size:var(--text-xs);color:var(--fg-muted);white-space:nowrap}
.num{font-variant-numeric:tabular-nums}
.ell{display:block;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ic{width:18px;height:18px;flex:none;fill:none;stroke:currentColor;stroke-width:1.5;stroke-linecap:round;stroke-linejoin:round}
.ic16{width:16px;height:16px}
.ic-sm{width:14px;height:14px}

/* KPI Grid */
.g4,.g3{display:grid;gap:var(--space-4)}
.g4{grid-template-columns:repeat(4,minmax(0,1fr))}
.g3{grid-template-columns:repeat(3,minmax(0,1fr))}
.card{
  min-width:0;
  background:var(--bg-elevated);
  border:1px solid var(--border-subtle);
  border-radius:var(--radius-lg);
  padding:var(--space-5);
  display:flex;
  flex-direction:column;
  gap:var(--space-2);
  box-shadow:var(--shadow-elev-1);
  transition:box-shadow var(--duration-normal) var(--ease-out),border-color var(--duration-normal) var(--ease-out),transform var(--duration-fast) var(--ease-out);
}
@media (hover:hover) and (pointer:fine){
  .card:hover{box-shadow:var(--shadow-elev-2);border-color:transparent;transform:translateY(-1px)}
}
.lab{
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:var(--space-3);
  font-size:var(--text-xs);
  font-weight:500;
  color:var(--fg-muted);
  text-transform:uppercase;
  letter-spacing:0.04em;
}
.lab .ic{color:var(--fg-muted)}
.kpi{font-size:var(--text-h2);font-weight:600;line-height:1.2;letter-spacing:-0.02em}
.unit{font-size:var(--text-sm);font-weight:400;color:var(--fg-muted)}
.sub{font-size:var(--text-xs);color:var(--fg-muted);display:flex;align-items:center;gap:var(--space-2);flex-wrap:wrap;min-height:17px}
.sub .dot{width:6px;height:6px;flex:none;border-radius:50%}
.recon{font-size:var(--text-xs);color:var(--fg-muted);margin-top:var(--space-2)}
.alert{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:var(--space-4);
  flex-wrap:wrap;
  padding:var(--space-4) var(--space-5);
  border:1px solid color-mix(in oklab,var(--status-critical) 25%,transparent);
  border-radius:var(--radius-md);
  background:color-mix(in oklab,var(--status-critical) 6%,transparent);
  font-size:var(--text-sm);
  color:var(--status-critical);
}
.alert strong{font-weight:600}
.alert .btn.sm{flex:none}

/* Charts */
.ch{gap:var(--space-4);min-height:260px}
.ch svg.plot{width:100%;height:160px;display:block}
.axis{display:flex;justify-content:space-between;font-size:var(--text-xs);color:var(--fg-muted);margin-top:var(--space-3)}

/* Table variants */
.th3,.r3{display:grid;grid-template-columns:48px minmax(0,1fr) 100px 52px;gap:var(--space-3);align-items:center;padding:0 var(--space-4)}
.th3{height:40px;background:var(--bg-base);border-bottom:1px solid var(--border-subtle);font-size:var(--text-xs);font-weight:500;color:var(--fg-muted);text-transform:uppercase;letter-spacing:0.04em}
.r3{height:68px;border-bottom:1px solid var(--border-subtle);cursor:pointer;transition:background var(--duration-fast) var(--ease-out)}
@media (hover:hover) and (pointer:fine){.r3:hover{background:var(--bg-base)}}
.r3:last-child{border-bottom:0}
.r3 .vv{text-align:right;font-size:var(--text-sm);font-weight:600}
.ver{
  height:36px;
  width:44px;
  padding:0;
  border:1px solid var(--border-subtle);
  border-radius:var(--radius-md);
  background:var(--bg-elevated);
  font-size:var(--text-sm);
  font-weight:500;
  cursor:pointer;
  transition:border-color var(--duration-fast) var(--ease-out),background var(--duration-fast) var(--ease-out);
}
.ver:hover{border-color:var(--fg-primary);background:var(--bg-base)}
.ver:active{transform:scale(0.95)}
.bh{display:flex;justify-content:space-between;align-items:center;padding:var(--space-4) var(--space-5);border-bottom:1px solid var(--border-subtle)}
.bh h3{font-size:var(--text-sm);font-weight:600}
.who{display:flex;align-items:center;gap:var(--space-2);min-width:0}
.who .av{width:28px;height:28px;font-size:var(--text-xs)}
.tmin{min-width:520px}

/* Pie chart legend */
.pie-legend{display:flex;flex-direction:column;gap:var(--space-2);flex:1 1 160px}
.pie-legend .st{justify-content:space-between;font-size:var(--text-sm)}
.pie-legend .st .st{font-weight:500;color:var(--fg-secondary)}
.axis.num{display:flex;justify-content:space-between;font-size:var(--text-sm);font-weight:600;color:var(--fg-secondary);margin-top:var(--space-3);padding-top:var(--space-3);border-top:1px solid var(--border-subtle)}

/* ============================================================
   DRAWER (desktop side panel) & MOBILE SHEET
   ============================================================ */
.veil{
  position:fixed;
  inset:0;
  z-index:calc(var(--z-drawer) - 1);
  background:var(--bg-overlay);
  opacity:0;
  visibility:hidden;
  transition:opacity var(--duration-normal) var(--ease-out),visibility var(--duration-normal) var(--ease-out);
}
.veil.open{opacity:1;visibility:visible}
.drawer{
  position:fixed;
  top:0;
  right:0;
  z-index:var(--z-drawer);
  width:420px;
  max-width:100%;
  height:100vh;
  max-height:100%;
  background:var(--bg-elevated);
  border-left:1px solid var(--border-subtle);
  box-shadow:var(--shadow-elev-3);
  padding:var(--space-6);
  display:flex;
  flex-direction:column;
  gap:var(--space-4);
  transform:translateX(100%);
  transition:transform var(--duration-slow) var(--ease-drawer);
}
.drawer.open{transform:translateX(0)}
.dl{display:flex;justify-content:space-between;gap:var(--space-4);padding:var(--space-3) 0;border-bottom:1px solid var(--border-subtle);font-size:var(--text-sm);color:var(--fg-muted)}
.dl span:last-child{color:var(--fg-primary);font-weight:500;text-align:right}

/* Mobile bottom nav */
.bottom,.sheet{display:none}

/* ============================================================
   CONTAINER QUERIES — Responsive behavior
   ============================================================ */
@container app (max-width:1160px){
  .side{width:80px}
  .logo{padding:0;justify-content:center}
  .logo .full,.navb .lbl,.me .nm{display:none}
  .logo .short{display:inline}
  .navb{justify-content:center;padding:0;height:48px}
  .navb .badge{position:absolute;top:4px;right:4px}
  .me{justify-content:center;padding:var(--space-4) 0}
  .top{padding:0 var(--space-5);gap:var(--space-4)}
  .date,.btxt{display:none}
  .ttl{flex:0 0 auto}
  .search{flex:1 1 auto}
  .acts{flex:0 0 auto}
  .main{padding:var(--space-6)}
  .g4,.g3{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@container app (max-width:720px){
  .side{position:fixed;left:0;right:auto;z-index:calc(var(--z-drawer) + 1);transform:translateX(-100%);transition:transform var(--duration-slow) var(--ease-drawer);box-shadow:var(--shadow-elev-3)}
  .side.open{transform:translateX(0)}
  .veil{display:block}
  .top{flex-wrap:wrap;gap:var(--space-3);padding:var(--space-3) var(--space-4);height:auto;min-height:56px}
  .ttl{flex:1 1 0;min-width:0;order:1}
  .date{display:block;order:2}
  .search{order:4;flex:1 0 100%}
  .search input{height:44px;font-size:16px}
  .acts{order:3;gap:var(--space-2)}
  .btn,.btn.sm{height:44px;padding:0 var(--space-4)}
  .icbtn{width:44px;height:44px}
  .ver{height:44px}
  .main{padding:var(--space-4);padding-bottom:100px}
  .g4,.g3{grid-template-columns:minmax(0,1fr)}
  .ar{grid-template-columns:1fr;gap:var(--space-2);padding:var(--space-3);text-align:left}
  .thead{display:none}
  .row{height:auto;padding:var(--space-3) 0;display:grid;gap:var(--space-2);border-bottom:1px solid var(--border-subtle)}
  .row:last-child{border-bottom:0}
  .r3{grid-template-columns:1fr 1fr;gap:var(--space-2);height:auto;padding:var(--space-3) 0}
  .th3{display:none}
  .tmin{min-width:0}
  .bottom{
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
    position:fixed;
    bottom:0;
    left:0;
    right:0;
    z-index:var(--z-sticky);
    background:var(--bg-elevated);
    border-top:1px solid var(--border-subtle);
    box-shadow:0 -4px 12px rgb(0 0 0 / 0.08);
  }
  .bottom .navb{flex-direction:column;justify-content:center;gap:4px;height:68px;font-size:var(--text-xs);border-radius:0;padding:0}
  .bottom .navb .lbl{display:block;flex:none}
  .bottom .navb.on{background:var(--accent-muted);color:var(--fg-primary)}
  .bottom .navb.on::before{content:"";position:absolute;left:var(--space-4);right:var(--space-4);top:0;height:3px;background:var(--accent);border-radius:0}
  .bottom .navb .badge{left:50%;top:4px;margin-left:4px}
  .sheet{
    display:flex;
    flex-direction:column;
    gap:2px;
    position:fixed;
    bottom:68px;
    left:0;
    right:0;
    z-index:var(--z-sticky);
    background:var(--bg-elevated);
    border-top:1px solid var(--border-subtle);
    padding:var(--space-2);
    box-shadow:0 -4px 12px rgb(0 0 0 / 0.08);
    max-height:50vh;
    overflow:auto;
  }
  .sheet .navb{justify-content:flex-start;padding:0 var(--space-4);gap:var(--space-3);height:48px}
  .sheet .navb .lbl{display:block}
  .drawer{width:100%;border-left:0;border-radius:var(--radius-2xl) var(--radius-2xl) 0 0;transform:translateY(100%);transition:transform var(--duration-slow) var(--ease-drawer)}
  .drawer.open{transform:translateY(0)}
}
@container app (max-width:480px){
  .main{padding:var(--space-3);padding-bottom:100px}
  .card{padding:var(--space-4)}
  .kpi{font-size:var(--text-h3)}
  .box{border-radius:var(--radius-md)}
  .btn{padding:0 var(--space-3)}
}

/* ============================================================
   PRINT
   ============================================================ */
@media print{
  .side,.top,.acts,.veil,.drawer,.bottom,.sheet,.btn,.icbtn,.ver{display:none !important}
  .app,.shell,.col,.main{display:block !important;width:100% !important;max-width:none !important;padding:0 !important}
  .box,.card{border:1px solid #ccc !important;box-shadow:none !important;break-inside:avoid}
  .row,.r3{border-bottom:1px solid #eee !important}
}
</style>
</head>
<body>
<div class="app" data-canvas-width="1440" data-canvas-height="2440" data-document-role="page" data-label="Desktop 1440">
<div class="shell">

<!-- ============================================================
     SIDEBAR
     ============================================================ -->
<aside class="side" aria-label="Menu principal" id="sidebar">
<div class="sidein">
<div class="logo"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path></svg><span class="full">Skilla</span><span class="short">S</span></div>
<nav class="nav">
<button type="button" class="navb on" aria-label="Visão Geral" aria-current="page"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z"></path></svg><span class="lbl">Visão Geral</span></button>
<button type="button" class="navb" aria-label="Disputas"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18M7 21h10M5 7h14M5 7l-3 7a3 3 0 0 0 6 0zM19 7l-3 7a3 3 0 0 0 6 0z"></path></svg><span class="lbl">Disputas</span><span class="badge num">4</span></button>
<button type="button" class="navb" aria-label="Financeiro"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v14H3zM3 10h18M16 15h2"></path></svg><span class="lbl">Financeiro</span></button>
<button type="button" class="navb" aria-label="Utilizadores"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"></path></svg><span class="lbl">Utilizadores</span></button>
<button type="button" class="navb" aria-label="Trabalhos e Contratos"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18v13H3zM8 7V4h8v3M3 13h18"></path></svg><span class="lbl">Trabalhos e Contratos</span></button>
<button type="button" class="navb" aria-label="Moderação"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg><span class="lbl">Moderação</span><span class="badge num">6</span></button>
<button type="button" class="navb" aria-label="Créditos e Monetização"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3a6 6 0 1 0 0 12A6 6 0 0 0 9 3zM18.1 10.4A6 6 0 1 1 10.4 18"></path></svg><span class="lbl">Créditos e Monetização</span></button>
<button type="button" class="navb" aria-label="Configurações"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M2 14h4M10 8h4M18 16h4"></path></svg><span class="lbl">Configurações</span></button>
<button type="button" class="navb" aria-label="Sistema e Auditoria"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg><span class="lbl">Sistema e Auditoria</span></button>
</nav>
<div class="me"><div class="av">AD</div><div class="nm"><strong>Admin</strong><span>Administrador Total</span></div></div>
</div>
</aside>

<!-- ============================================================
     VEIL (mobile sidebar backdrop)
     ============================================================ -->
<div class="veil" id="veil" aria-hidden="true"></div>

<!-- ============================================================
     MAIN CONTENT
     ============================================================ -->
<div class="col">
<header class="top">
<div class="ttl"><h1>Visão Geral</h1><div class="meta date">Segunda, 12 de Maio de 2025</div></div>
<label class="search"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3a8 8 0 1 0 0 16 8 8 0 0 0 0-16zM21 21l-4.3-4.3"></path></svg><input type="search" aria-label="Pesquisar utilizador, contrato, job..." placeholder="Pesquisar utilizador, contrato, job..."></label>
<div class="acts">
<button type="button" class="btn" aria-label="Exportar CSV"><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"></path></svg><span class="btxt">Exportar CSV</span></button>
<button type="button" class="icbtn" aria-label="Notificações, há novas"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9M10.3 21a1.9 1.9 0 0 0 3.4 0"></path></svg><span class="bell"></span></button>
<div class="av">AD</div>
</div>
</header>

<main class="main" id="mainContent">

<!-- ============================================================
     SECTION: Precisa de atenção
     ============================================================ -->
<section class="sec entrance slide-up entrance-stagger-1">
<div class="sec-head"><h2>Precisa de atenção</h2></div>
<div class="box"><div class="scroll"><div class="att">
<div class="ar thead"><span>Tipo</span><span>Detalhe</span><span>Valor em jogo</span><span>Tempo em aberto</span><span>Ação</span></div>
<div class="ar row"><span class="st bad"><span class="dot" style="background:var(--status-critical)"></span>Em disputa</span><span style="min-width:0"><span class="t15 ell">#1024 · Logo Skilla</span><span class="meta ell">Nelson Cardoso vs Ana Kiala</span></span><span style="min-width:0"><span class="val num"><svg class="ic ic16" viewBox="0 0 24 24" role="img" aria-label="Retido"><path d="M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4"></path></svg>150.000 Kz</span><span class="meta ell">Em escrow</span></span><span class="time num">5 dias</span><span><button type="button" class="btn sm">Ver disputa</button></span></div>
<div class="ar row"><span class="st warn"><span class="dot" style="background:var(--status-warn)"></span>Entrega sem resposta</span><span style="min-width:0"><span class="t15 ell">Website para Restaurante</span><span class="meta ell">Cliente ainda não respondeu à entrega</span></span><span style="min-width:0"><span class="val num">320.000 Kz</span><span class="meta ell"></span></span><span class="time num">3 dias</span><span><button type="button" class="btn sm">Ver entrega</button></span></div>
<div class="ar row"><span class="st warn"><span class="dot" style="background:var(--status-warn)"></span>Prazo ultrapassado</span><span style="min-width:0"><span class="t15 ell">Identidade Visual Barber Shop</span><span class="meta ell">Entrega em atraso</span></span><span style="min-width:0"><span class="val num">85.000 Kz</span><span class="meta ell"></span></span><span class="time num">2 dias</span><span><button type="button" class="btn sm">Ver contrato</button></span></div>
<div class="ar row"><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Levantamento pendente</span><span style="min-width:0"><span class="t15 ell">Paulo Manuel</span><span class="meta ell">Pedido de levantamento</span></span><span style="min-width:0"><span class="val num">45.000 Kz</span><span class="meta ell">Aguarda aprovação</span></span><span class="time num">1 dia</span><span><button type="button" class="btn sm">Rever pedido</button></span></div>
<div class="ar row"><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Denúncia</span><span style="min-width:0"><span class="t15 ell">Mensagem reportada</span><span class="meta ell">Job #88</span></span><span style="min-width:0"><span class="val num">—</span><span class="meta ell"></span></span><span class="time num">14 h</span><span><button type="button" class="btn sm">Moderar</button></span></div>
<div class="ar row"><span class="st bad"><span class="dot" style="background:var(--status-critical)"></span>Cron falhou</span><span style="min-width:0"><span class="t15 ell">Expirar jobs</span><span class="meta ell">Falhou às 00:00</span></span><span style="min-width:0"><span class="val num">—</span><span class="meta ell"></span></span><span class="time num">9 h</span><span><button type="button" class="btn sm">Ver registo</button></span></div>
</div></div></div>
</section>

<!-- ============================================================
     SECTION: Financeiro
     ============================================================ -->
<section class="sec entrance slide-up entrance-stagger-2">
<div class="sec-head"><h2>Financeiro — Kz</h2></div>
<div class="g4">
<div class="card hover-lift"><div class="lab"><span>Total retido em escrow agora</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 11h14v10H5zM8 11V7a4 4 0 0 1 8 0v4"></path></svg></div><div class="kpi num">850.000 Kz</div><div class="sub num"><span class="dot" style="background:var(--status-critical)"></span>Em risco</div></div>
<div class="card hover-lift"><div class="lab"><span>Soma carteiras</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v14H3zM3 10h18M16 15h2"></path></svg></div><div class="kpi num">2.300.000 Kz</div><div class="sub num">Saldo disponível dos utilizadores</div></div>
<div class="card hover-lift"><div class="lab"><span>Volume hoje</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg></div><div class="kpi num">120.000 Kz</div><div class="sub num">7 dias 980.000 Kz · 30 dias 5.750.000 Kz</div></div>
<div class="card hover-lift"><div class="lab"><span>Receita · Comissões 10%</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 5L5 19M6.5 4a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM17.5 15a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z"></path></svg></div><div class="kpi num">420.000 Kz</div><div class="sub num">Sobre contratos liberados</div></div>
<div class="card hover-lift"><div class="lab"><span>Receita · Venda de créditos</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3a6 6 0 1 0 0 12A6 6 0 0 0 9 3zM18.1 10.4A6 6 0 1 1 10.4 18"></path></svg></div><div class="kpi num">85.000 Kz</div><div class="sub num">Pacotes vendidos</div></div>
<div class="card hover-lift"><div class="lab"><span>Receita · Boosts</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2L3 14h9l-1 8 10-12h-9z"></path></svg></div><div class="kpi num">30.000 Kz</div><div class="sub num">Destaques pagos</div></div>
<div class="card hover-lift"><div class="lab"><span>Total recargas</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M19 12l-7 7-7-7"></path></svg></div><div class="kpi num">3.100.000 Kz</div><div class="sub num">Entradas nas carteiras</div></div>
<div class="card hover-lift"><div class="lab"><span>Total levantamentos</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"></path></svg></div><div class="kpi num">610.000 Kz</div><div class="sub num">Reembolsado 95.000 Kz</div></div>
</div>
<div class="alert" role="alert"><span class="num"><strong>Reconciliação diverge em 1.195.000 Kz.</strong> Recargas − Levantamentos = 2.490.000 Kz · Saldos carteiras + Escrow retido + Receita = 3.685.000 Kz</span><button type="button" class="btn sm">Rever movimentos</button></div>
<p class="recon">Recargas − Levantamentos = Saldos carteiras + Escrow retido + Receita</p>
</section>

<!-- ============================================================
     SECTION: Créditos
     ============================================================ -->
<section class="sec entrance slide-up entrance-stagger-3">
<div class="sec-head"><h2>Créditos</h2><div style="display:flex;gap:var(--space-3);flex-wrap:wrap"><button type="button" class="btn">Ver histórico</button><button type="button" class="btn dark">Atribuir créditos</button></div></div>
<div class="g4">
<div class="card hover-lift"><div class="lab"><span class="ell">Em circulação</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-3-6.7M21 3v6h-6"></path></svg></div><div class="kpi num">3.450 <span class="unit">créditos</span></div></div>
<div class="card hover-lift"><div class="lab"><span class="ell">Comprados</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M19 12l-7 7-7-7"></path></svg></div><div class="kpi num">5.200 <span class="unit">créditos</span></div></div>
<div class="card hover-lift"><div class="lab"><span class="ell">Atribuídos grátis</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8h18v4H3zM5 12v9h14v-9M12 8v13M12 8S10 3 7.500 4.500 9 8 12 8zM12 8s2-5 4.500-3.500S15 8 12 8z"></path></svg></div><div class="kpi num">2.500 <span class="unit">créditos</span></div></div>
<div class="card hover-lift"><div class="lab"><span class="ell">Gastos em propostas</span><svg class="ic ic16" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4z"></path></svg></div><div class="kpi num">4.250 <span class="unit">créditos</span></div></div>
</div>
<div class="alert" role="alert"><span class="num"><strong>Verificação diverge em 580 créditos.</strong> 5.200 + 2.500 − 4.830 = 2.870 créditos · Em circulação regista 3.450 créditos</span><button type="button" class="btn sm">Rever movimentos</button></div>
<p class="recon">Comprados + Atribuídos − Gastos = Em circulação</p>
</section>

<!-- ============================================================
     SECTION: Atividade
     ============================================================ -->
<section class="sec entrance slide-up entrance-stagger-4">
<h2>Atividade</h2>
<div class="g3">
<div class="card hover-lift"><div class="lab">Utilizadores</div><div class="kpi num">1.240 <span class="unit">totais</span></div><div class="kv num" style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:var(--space-2) 0"><span>Novos 7 dias</span><b>85</b><span>Ativos</span><b>410</b><span>Clientes / Freelancers</span><b>520 / 720</b></div></div>
<div class="card hover-lift"><div class="lab">Trabalhos</div><div class="kpi num">275 <span class="unit">no total</span></div><div class="kv num" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:var(--space-2) 0"><span>Rascunho</span><b>30</b><span>Aberto</span><b>120</b><span>Contratado</span><b>85</b><span>Expirado</span><b>40</b></div></div>
<div class="card hover-lift"><div class="lab">Propostas</div><div class="kpi num">640</div><div class="kv num"><span>Média por job</span><b>5,3</b></div></div>
<div class="card hover-lift"><div class="lab">Contratos</div><div class="kv num" style="display:flex;flex-wrap:wrap;gap:var(--space-3) var(--space-6)"><span class="st ok"><span class="dot" style="background:var(--status-ok)"></span>Ativos</span><b>45</b><span class="st warn"><span class="dot" style="background:var(--status-warn)"></span>Em revisão</span><b>12</b><span class="st bad"><span class="dot" style="background:var(--status-critical)"></span>Em disputa</span><b>4</b><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Concluídos</span><b>78</b></div></div>
<div class="card hover-lift"><div class="lab">Conversão</div><div class="kpi num">22%</div></div>
<div class="card hover-lift"><div class="lab">Disputas</div><div class="kpi num">3,1%</div></div>
</div>

<div class="g3">
<div class="card ch hover-lift"><div class="lab"><span>Registos · 30 dias</span><span class="num">pico 19</span></div>
<svg class="plot" viewBox="0 0 300 160" preserveAspectRatio="none" role="img" aria-label="Registos diários nos últimos 30 dias, pico de 19">
<rect x="2" y="80" width="6" height="48" fill="var(--border-subtle)"></rect>
<rect x="12" y="60" width="6" height="64" fill="var(--border-subtle)"></rect>
<rect x="22" y="96" width="6" height="41" fill="var(--border-subtle)"></rect>
<rect x="32" y="24" width="6" height="87" fill="var(--border-subtle)"></rect>
<rect x="42" y="44" width="6" height="74" fill="var(--border-subtle)"></rect>
<rect x="52" y="80" width="6" height="48" fill="var(--border-subtle)"></rect>
<rect x="62" y="72" width="6" height="56" fill="var(--border-subtle)"></rect>
<rect x="72" y="32" width="6" height="84" fill="var(--border-subtle)"></rect>
<rect x="82" y="56" width="6" height="67" fill="var(--border-subtle)"></rect>
<rect x="92" y="64" width="6" height="62" fill="var(--border-subtle)"></rect>
<rect x="102" y="88" width="6" height="45" fill="var(--border-subtle)"></rect>
<rect x="112" y="40" width="6" height="80" fill="var(--border-subtle)"></rect>
<rect x="122" y="72" width="6" height="56" fill="var(--border-subtle)"></rect>
<rect x="132" y="56" width="6" height="67" fill="var(--border-subtle)"></rect>
<rect x="142" y="32" width="6" height="84" fill="var(--border-subtle)"></rect>
<rect x="152" y="72" width="6" height="56" fill="var(--border-subtle)"></rect>
<rect x="162" y="24" width="6" height="87" fill="var(--border-subtle)"></rect>
<rect x="172" y="80" width="6" height="48" fill="var(--border-subtle)"></rect>
<rect x="182" y="88" width="6" height="45" fill="var(--border-subtle)"></rect>
<rect x="192" y="56" width="6" height="67" fill="var(--border-subtle)"></rect>
<rect x="202" y="80" width="6" height="48" fill="var(--border-subtle)"></rect>
<rect x="212" y="64" width="6" height="62" fill="var(--border-subtle)"></rect>
<rect x="222" y="56" width="6" height="67" fill="var(--border-subtle)"></rect>
<rect x="232" y="40" width="6" height="80" fill="var(--border-subtle)"></rect>
<rect x="242" y="72" width="6" height="56" fill="var(--border-subtle)"></rect>
<rect x="252" y="88" width="6" height="45" fill="var(--border-subtle)"></rect>
<rect x="262" y="56" width="6" height="67" fill="var(--border-subtle)"></rect>
<rect x="272" y="56" width="6" height="67" fill="var(--border-subtle)"></rect>
<rect x="282" y="24" width="6" height="87" fill="var(--fg-primary)"></rect>
<rect x="292" y="56" width="6" height="67" fill="var(--border-subtle)"></rect>
</svg>
<div class="axis"><span>Há 30 dias</span><span>Hoje</span></div>
</div>
<div class="card ch hover-lift"><div class="lab"><span>Volume Kz · 30 dias</span><span class="num">5.750.000 Kz</span></div>
<svg class="plot" viewBox="0 0 300 160" preserveAspectRatio="none" role="img" aria-label="Volume diário em Kwanzas nos últimos 30 dias">
<path d="M0 40H300M0 100H300M0 159H300" stroke="var(--border-subtle)" stroke-width="1" fill="none" vector-effect="non-scaling-stroke"></path>
<polyline points="0,102 21,94 42,108 63,86 84,92 105,78 126,89 147,72 168,81 189,64 210,76 231,50 252,68 273,58 300,86" fill="none" stroke="var(--fg-primary)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"></polyline>
</svg>
<div class="axis"><span>Há 30 dias</span><span>Hoje</span></div>
</div>
<div class="card ch hover-lift"><div class="lab"><span>Receita por origem</span></div>
<div style="display:flex;align-items:center;gap:var(--space-5);flex-wrap:wrap">
<svg viewBox="0 0 100 100" width="128" height="128" role="img" aria-label="Comissões 79%, venda de créditos 16%, boosts 5%" style="flex:none;transform:rotate(-90deg)"><circle cx="50" cy="50" r="40" fill="none" stroke="var(--status-ok)" stroke-width="12" stroke-dasharray="197.3 251.33"></circle><circle cx="50" cy="50" r="40" fill="none" stroke="var(--fg-primary)" stroke-width="12" stroke-dasharray="39.9 251.33" stroke-dashoffset="-197.3"></circle><circle cx="50" cy="50" r="40" fill="none" stroke="var(--status-neutral)" stroke-width="12" stroke-dasharray="14.1 251.33" stroke-dashoffset="-237.2"></circle></svg>
<div class="pie-legend num">
<div class="st"><span class="st"><span class="dot" style="background:var(--status-ok)"></span>Comissões</span><span>420.000 Kz</span></div>
<div class="st"><span class="st"><span class="dot" style="background:var(--fg-primary)"></span>Créditos</span><span>85.000 Kz</span></div>
<div class="st"><span class="st"><span class="dot" style="background:var(--status-neutral)"></span>Boosts</span><span>30.000 Kz</span></div>
</div>
</div>
<div class="axis num"><span>Receita total</span><span>535.000 Kz</span></div>
</div>
</section>

<!-- ============================================================
     SECTION: Recentes
     ============================================================ -->
<section class="sec entrance slide-up entrance-stagger-5">
<div class="sec-head"><h2>Recentes</h2></div>
<div class="g3">
<div class="box">
<div class="bh"><h3>Últimas disputas</h3><button type="button" class="btn sm">Ver tudo</button></div>
<div class="scroll"><div class="tmin">
<div class="th3 thead"><span>Data</span><span>Detalhe · Estado</span><span>Valor</span><span></span></div>
<div class="r3 row"><span class="time num">12/05</span><span class="who"><span class="av">AK</span><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">#1024 Logo Skilla</span><span class="st bad"><span class="dot" style="background:var(--status-critical)"></span>Em disputa</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">150.000 Kz</span><button type="button" class="ver" aria-label="Ver #1024 Logo Skilla">Ver</button></div>
<div class="r3 row"><span class="time num">10/05</span><span class="who"><span class="av">NC</span><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">#1017 App de entregas</span><span class="st bad"><span class="dot" style="background:var(--status-critical)"></span>Em disputa</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">240.000 Kz</span><button type="button" class="ver" aria-label="Ver #1017 App de entregas">Ver</button></div>
<div class="r3 row"><span class="time num">08/05</span><span class="who"><span class="av">PM</span><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">#1009 Vídeo promocional</span><span class="st warn"><span class="dot" style="background:var(--status-warn)"></span>Em revisão</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">60.000 Kz</span><button type="button" class="ver" aria-label="Ver #1009 Vídeo promocional">Ver</button></div>
<div class="r3 row"><span class="time num">03/05</span><span class="who"><span class="av">LD</span><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">#0998 Tradução</span><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Concluído</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">25.000 Kz</span><button type="button" class="ver" aria-label="Ver #0998 Tradução">Ver</button></div>
</div></div>
</div>
<div class="box">
<div class="bh"><h3>Últimas transações</h3><button type="button" class="btn sm">Ver tudo</button></div>
<div class="scroll"><div class="tmin">
<div class="th3 thead"><span>Data</span><span>Detalhe · Estado</span><span>Valor</span><span></span></div>
<div class="r3 row"><span class="time num">12/05</span><span class="who"><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">Website Restaurante</span><span class="st warn"><span class="dot" style="background:var(--status-warn)"></span>Escrow retido</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">320.000 Kz</span><button type="button" class="ver" aria-label="Ver Website Restaurante">Ver</button></div>
<div class="r3 row"><span class="time num">12/05</span><span class="who"><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">Catálogo digital</span><span class="st ok"><span class="dot" style="background:var(--status-ok)"></span>Liberado</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">90.000 Kz</span><button type="button" class="ver" aria-label="Ver Catálogo digital">Ver</button></div>
<div class="r3 row"><span class="time num">11/05</span><span class="who"><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">Barber Shop</span><span class="st warn"><span class="dot" style="background:var(--status-warn)"></span>Escrow retido</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">85.000 Kz</span><button type="button" class="ver" aria-label="Ver Barber Shop">Ver</button></div>
<div class="r3 row"><span class="time num">10/05</span><span class="who"><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">Fotografia de produto</span><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Devolvido</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">40.000 Kz</span><button type="button" class="ver" aria-label="Ver Fotografia de produto">Ver</button></div>
</div></div>
</div>
<div class="box">
<div class="bh"><h3>Últimos utilizadores</h3><button type="button" class="btn sm">Ver tudo</button></div>
<div class="scroll"><div class="tmin">
<div class="th3 thead"><span>Data</span><span>Detalhe · Estado</span><span>Saldo</span><span></span></div>
<div class="r3 row"><span class="time num">12/05</span><span class="who"><span class="av">AK</span><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">Ana Kiala</span><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Freelancer</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">35.000 Kz</span><button type="button" class="ver" aria-label="Ver Ana Kiala">Ver</button></div>
<div class="r3 row"><span class="time num">12/05</span><span class="who"><span class="av">NC</span><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">Nelson Cardoso</span><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Cliente</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">12.000 Kz</span><button type="button" class="ver" aria-label="Ver Nelson Cardoso">Ver</button></div>
<div class="r3 row"><span class="time num">11/05</span><span class="who"><span class="av">PM</span><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">Paulo Manuel</span><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Freelancer</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">45.000 Kz</span><button type="button" class="ver" aria-label="Ver Paulo Manuel">Ver</button></div>
<div class="r3 row"><span class="time num">11/05</span><span class="who"><span class="av">LD</span><span style="min-width:0"><span class="ell" style="font-size:var(--text-body);font-weight:500">Luísa Domingos</span><span class="st neutral"><span class="dot" style="background:var(--status-neutral)"></span>Cliente</span></span></span><span class="vv num" style="font-size:var(--text-sm);font-weight:600">0 Kz</span><button type="button" class="ver" aria-label="Ver Luísa Domingos">Ver</button></div>
</div></div>
</div>
</div>
</section>

</main>

<!-- ============================================================
     MOBILE BOTTOM NAV
     ============================================================ -->
<nav class="bottom" aria-label="Navegação inferior">
<button type="button" class="navb on" aria-label="Visão Geral"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z"></path></svg><span class="lbl">Visão Geral</span></button>
<button type="button" class="navb" aria-label="Disputas"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18M7 21h10M5 7h14M5 7l-3 7a3 3 0 0 0 6 0zM19 7l-3 7a3 3 0 0 0 6 0z"></path></svg><span class="lbl">Disputas</span><span class="badge num">4</span></button>
<button type="button" class="navb" aria-label="Financeiro"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v14H3zM3 10h18M16 15h2"></path></svg><span class="lbl">Financeiro</span></button>
<button type="button" class="navb" aria-label="Moderação"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg><span class="lbl">Moderação</span><span class="badge num">6</span></button>
<button type="button" class="navb" aria-label="Mais"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg><span class="lbl">Mais</span></button>
</nav>

<!-- ============================================================
     MOBILE SHEET (More menu)
     ============================================================ -->
<div class="sheet" id="sheet" aria-hidden="true">
<button type="button" class="navb" aria-label="Utilizadores"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"></path></svg><span class="lbl">Utilizadores</span></button>
<button type="button" class="navb" aria-label="Trabalhos e Contratos"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h18v13H3zM8 7V4h8v3M3 13h18"></path></svg><span class="lbl">Trabalhos e Contratos</span></button>
<button type="button" class="navb" aria-label="Créditos e Monetização"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3a6 6 0 1 0 0 12A6 6 0 0 0 9 3zM18.1 10.4A6 6 0 1 1 10.4 18"></path></svg><span class="lbl">Créditos e Monetização</span></button>
<button type="button" class="navb" aria-label="Configurações"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M2 14h4M10 8h4M18 16h4"></path></svg><span class="lbl">Configurações</span></button>
<button type="button" class="navb" aria-label="Sistema e Auditoria"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12h-4l-3 9L9 3l-3 9H2"></path></svg><span class="lbl">Sistema e Auditoria</span></button>
</div>

</div>
</div>

<!-- ============================================================
     DRAWER (Desktop right panel - placeholder for future use)
     ============================================================ -->
<div class="drawer" id="drawer" aria-label="Painel lateral" role="dialog" aria-modal="true">
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-2)">
<h3 style="font-size:var(--text-h3);font-weight:600">Detalhes</h3>
<button type="button" class="icbtn" aria-label="Fechar painel"><svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"></path></svg></button>
</div>
<div class="dl"><span>Contrato</span><span>#1024</span></div>
<div class="dl"><span>Status</span><span class="st bad"><span class="dot" style="background:var(--status-critical)"></span>Em disputa</span></div>
<div class="dl"><span>Valor</span><span class="num">150.000 Kz</span></div>
<div class="dl"><span>Cliente</span><span>Nelson Cardoso</span></div>
<div class="dl"><span>Freelancer</span><span>Ana Kiala</span></div>
<div class="dl"><span>Iniciado em</span><span>07/05/2025</span></div>
<div style="margin-top:auto;display:flex;gap:var(--space-3)"><button type="button" class="btn" style="flex:1">Ver disputa</button><button type="button" class="btn dark" style="flex:1">Resolver</button></div>
</div>

<script>
// ============================================================
// MINIMAL JS — Only what CSS cannot do
// ============================================================
(function(){
  'use strict';

  // Elements
  const sidebar = document.getElementById('sidebar');
  const veil = document.getElementById('veil');
  const drawer = document.getElementById('drawer');
  const sheet = document.getElementById('sheet');
  const menuBtn = document.querySelector('.icbtn[aria-label*="Menu"], .icbtn[aria-label*="Mais"]');
  const sheetTrigger = document.querySelector('.bottom .navb[aria-label="Mais"]');
  const drawerClose = drawer?.querySelector('.icbtn[aria-label="Fechar painel"]');

  // Mobile sidebar toggle
  function toggleSidebar(open){
    if(!sidebar || !veil) return;
    const isOpen = open ?? !sidebar.classList.contains('open');
    sidebar.classList.toggle('open', isOpen);
    veil.classList.toggle('open', isOpen);
    veil.setAttribute('aria-hidden', !isOpen);
    document.body.style.overflow = isOpen ? 'hidden' : '';
  }
  veil?.addEventListener('click', () => toggleSidebar(false));

  // Mobile sheet (More menu)
  function toggleSheet(open){
    if(!sheet) return;
    const isOpen = open ?? sheet.getAttribute('aria-hidden') === 'true';
    sheet.setAttribute('aria-hidden', !isOpen);
  }
  sheetTrigger?.addEventListener('click', () => toggleSheet());
  sheet?.addEventListener('click', (e) => {
    if(e.target.closest('.navb')) toggleSheet(false);
  });

  // Drawer (desktop) - demo open on row click
  document.querySelectorAll('.row[style*="cursor:pointer"], .r3.row').forEach(row => {
    row.addEventListener('click', (e) => {
      if(e.target.closest('button, a')) return;
      if(drawer){
        drawer.classList.add('open');
        document.body.style.overflow = 'hidden';
      }
    });
  });
  drawerClose?.addEventListener('click', () => {
    drawer.classList.remove('open');
    document.body.style.overflow = '';
  });
  veil?.addEventListener('click', () => {
    if(drawer?.classList.contains('open')){
      drawer.classList.remove('open');
      document.body.style.overflow = '';
    }
  });

  // Keyboard: Escape closes drawers/sheets
  document.addEventListener('keydown', (e) => {
    if(e.key === 'Escape'){
      toggleSidebar(false);
      toggleSheet(false);
      if(drawer?.classList.contains('open')){
        drawer.classList.remove('open');
        document.body.style.overflow = '';
      }
    }
  });

  // Focus trap for drawer (basic)
  function trapFocus(element){
    const focusable = element.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    element.addEventListener('keydown', (e) => {
      if(e.key !== 'Tab') return;
      if(e.shiftKey && document.activeElement === first){
        e.preventDefault(); last.focus();
      }else if(!e.shiftKey && document.activeElement === last){
        e.preventDefault(); first.focus();
      }
    });
  }
  if(drawer) trapFocus(drawer);

  // Respect prefers-reduced-motion for any JS-triggered animation
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(reduceMotion){
    document.documentElement.style.setProperty('--duration-fast', '0ms');
    document.documentElement.style.setProperty('--duration-base', '0ms');
    document.documentElement.style.setProperty('--duration-normal', '0ms');
    document.documentElement.style.setProperty('--duration-slow', '0ms');
    document.documentElement.style.setProperty('--duration-entrance', '0ms');
  }

  // Initialize entrance animations after paint (prevents flash)
  requestAnimationFrame(() => {
    document.getElementById('mainContent')?.classList.add('entrance-ready');
  });
})();
</script>
</body>
</html>