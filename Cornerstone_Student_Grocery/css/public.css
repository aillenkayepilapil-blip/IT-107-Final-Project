/* Cornerstone public UI: home, log-in, register, OTP. Loaded AFTER style.css and modal.css.
   Everything is scoped to logged-out pages (body[data-idle="0"]) or to the new .cs-* classes,
   so the logged-in user/admin pages are not affected. */

/* ---------- Header (green band) ---------- */

/* ---------- Home page ---------- */
body:has(.cs-home) main{max-width:none;width:100%;margin:0;padding:0}
body[data-idle="0"]:has(.cs-home){background:#fff}
.home-backdrop{pointer-events:none;user-select:none}
.cs-home{max-width:1320px;margin:0 auto;padding:clamp(1rem,3vw,2.2rem) clamp(.8rem,2vw,1.5rem) 1.5rem}
.cs-hero{position:relative;display:grid;grid-template-columns:1.08fr .92fr;min-height:400px;border-radius:22px;overflow:hidden;color:#fff;background:radial-gradient(circle 120px at 10% 28%,rgba(226,182,96,.2),transparent),radial-gradient(circle 100px at 34% 78%,rgba(226,182,96,.14),transparent),radial-gradient(circle 90px at 55% 15%,rgba(255,255,255,.1),transparent),linear-gradient(100deg,#0b0c0d 0%,#101b1a 55%,#0f3a35 100%)}
.cs-hero__copy{position:relative;z-index:2;display:flex;flex-direction:column;align-items:flex-start;justify-content:center;gap:1rem;padding:2.2rem clamp(1.5rem,4vw,3.4rem)}
.cs-kicker{display:inline-flex;align-items:center;gap:.5rem;padding:.4rem 1.1rem;border:1.5px solid #e2b660;border-radius:999px;background:rgba(0,0,0,.35);color:#e2b660;font-size:.85rem;font-weight:600}
.cs-hero h1{margin:0;font-size:clamp(2rem,4.3vw,3.7rem);line-height:1.02;font-weight:800;letter-spacing:-.02em;color:#fff}
.cs-hero h1 em{display:block;font-style:normal;color:#d3202f}
.cs-hero__intro{margin:0;font-size:clamp(1rem,1.5vw,1.2rem);line-height:1.35;color:#fff}
.cs-actions{display:flex;flex-wrap:wrap;gap:1rem;margin-top:.6rem}
.cs-btn{display:inline-flex;align-items:center;gap:.5rem;padding:.85rem 1.8rem;border:2px solid #e2b660;border-radius:999px;font-weight:700;font-size:.95rem;text-transform:uppercase;text-decoration:none;color:#fff;transition:filter .15s,transform .15s}
.cs-btn--join{background:linear-gradient(180deg,#a3182f,#6d0b1c);box-shadow:0 0 14px rgba(226,182,96,.35)}
.cs-btn--ghost{background:rgba(0,0,0,.35);font-size:.82rem}
.cs-btn:hover{filter:brightness(1.12);transform:translateY(-1px)}
.cs-hero__art{position:relative;margin-left:-7%;min-height:260px;overflow:hidden;border-left:20px solid #8f1228;border-top-left-radius:30% 100%}
.cs-hero__art img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 25%}
.cs-cats{display:flex;gap:.8rem;overflow-x:auto;margin-top:1.6rem;padding:.4rem .2rem 1rem;scroll-margin-top:1rem}
.cs-cat{flex:0 0 auto;display:flex;flex-direction:column;align-items:center;gap:.4rem;min-width:96px;padding:.8rem .6rem;border:1px solid #e4e8e4;border-radius:14px;background:#fff;color:#17191b;font-size:.8rem;font-weight:600;text-align:center}
.cs-cat__icon{display:grid;place-items:center;width:46px;height:46px;border-radius:50%;background:#eaf7ec;font-size:1.5rem}

/* ---------- Home footer ---------- */
.cs-footer{margin-top:2rem;padding:2.2rem clamp(1rem,4vw,3rem) 1rem;background:#14181a;color:#cfd4d2;font-size:.9rem}
.cs-footer__main{display:grid;grid-template-columns:1.4fr 1fr 1.3fr 1fr;gap:2rem;max-width:1320px;margin:0 auto}
.cs-footer__col{display:flex;flex-direction:column;gap:.35rem}
.cs-footer strong{display:block;margin-bottom:.4rem;color:#fff}
.cs-footer a{color:#cfd4d2;text-decoration:none}.cs-footer a:hover{color:#e2b660}
.cs-footer__brand{display:flex;align-items:center;gap:.7rem;color:#fff}
.cs-footer__brand img{width:48px;height:48px;border-radius:50%;background:#fff}
.cs-footer__brand em{display:block;font-style:normal;color:#e2b660;font-size:.8rem}
.cs-footer__bottom{display:flex;flex-wrap:wrap;justify-content:space-between;gap:.6rem;max-width:1320px;margin:1.6rem auto 0;padding-top:1rem;border-top:1px solid rgba(255,255,255,.12);font-size:.8rem}
.cs-footer__bottom nav{display:flex;gap:1.2rem}

/* ---------- Pop-up (log-in / register / OTP) ---------- */
body[data-idle="0"] .modal{padding:1rem;background:rgba(20,22,22,.62)}
body[data-idle="0"] .modal-box{display:grid;grid-template-columns:1fr 1fr;grid-template-rows:minmax(0,1fr);max-width:760px;min-height:min(520px,92vh);max-height:92vh;border-radius:6px;background:#fff;box-shadow:0 20px 60px rgba(0,0,0,.4);overflow:hidden}
body[data-idle="0"] .modal-box:has(#login-form) .modal-art{order:2}
body[data-idle="0"] .modal-box:has(#reg-form) .modal-art{order:-1}
body[data-idle="0"] .modal-art.has-photo{position:relative;padding:0;background:#fff}
body[data-idle="0"] .modal-art.has-photo img{position:absolute;inset:10px;width:calc(100% - 20px);height:calc(100% - 20px);object-fit:cover}
body[data-idle="0"] .modal-art:not(.has-photo){padding:2.5rem 2rem;background:linear-gradient(135deg,#0b0c0d,#0f3a35)}
body[data-idle="0"] .modal-art .tagline{color:#fff}
body[data-idle="0"] .modal-art .tagline span{color:#e2b660}
body[data-idle="0"] .modal-form{display:flex;flex-direction:column;min-height:0;padding:1.8rem 2.2rem;overflow-y:auto;color:#1a1a1a}
body[data-idle="0"] .switch-row{order:9;margin:1rem 0 0;text-align:center;font-size:.75rem;color:#555}
body[data-idle="0"] .switch-row a{color:#111;font-weight:700}
body[data-idle="0"] .modal-box:has(#login-form) .switch-row{display:none}
body[data-idle="0"] .pop-form{color:#1a1a1a}
body[data-idle="0"] .pop-form h2{margin:.2rem 0 1rem;font-size:1.3rem;font-weight:700;text-align:center;text-transform:capitalize;color:#111}

/* step tabs: "Step 1  Step 2  Step 3" */
body[data-idle="0"] .steps{display:flex;justify-content:center;gap:1.6rem;margin:.3rem 0 1rem;padding:0;list-style:none}
body[data-idle="0"] .steps li{flex:none;display:block;position:static;font-size:.85rem;font-weight:400;color:#555}
body[data-idle="0"] .steps li::before{content:none;display:none}
body[data-idle="0"] .steps li::after{content:"Step " attr(data-n)}
body[data-idle="0"] .steps li.active{font-weight:600;color:#111;text-decoration:underline;text-underline-offset:4px}
body[data-idle="0"] .steps .dot,body[data-idle="0"] .steps .lbl{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
body[data-idle="0"] .step-title{margin:0 0 .8rem;padding:0;border:0;font-size:.78rem;font-weight:500;text-align:center;color:#666}

/* fields */
body[data-idle="0"] .pop-form .field{display:block;margin:0}
body[data-idle="0"] .pop-form .field>label{display:block;margin:0 0 .25rem;font-size:.72rem;font-weight:600;color:#222}
body[data-idle="0"] .pop-form .field>:not(label){grid-column:auto}
body[data-idle="0"] .pop-form .field input:not([type="checkbox"]):not([type="hidden"]),body[data-idle="0"] .pop-form .field select{width:100%;height:38px;box-sizing:border-box;padding:0 .75rem;border:1px solid #d6d6d6;border-radius:3px;background:#fff;font:inherit;font-size:.8rem;color:#111}
body[data-idle="0"] .pop-form .field input:focus,body[data-idle="0"] .pop-form .field select:focus{outline:0;border-color:#20a436;box-shadow:0 0 0 3px rgba(32,164,54,.18)}
body[data-idle="0"] .pop-form .field input[readonly]{background:#f3f3f3;color:#777}
body[data-idle="0"] .pop-form #age{pointer-events:none;cursor:not-allowed}
body[data-idle="0"] .pop-form #age::placeholder{color:#8a8a8a;font-style:italic}
body[data-idle="0"] .pop-form .req{color:#d3202f}
body[data-idle="0"] .pop-form .opt{margin-left:.3rem;font-size:.68rem;font-weight:400;color:#d3202f}
body[data-idle="0"] .pop-form .field.check label{display:flex;gap:.5rem;font-size:.7rem;font-weight:400;line-height:1.4;color:#444}
body[data-idle="0"] .pop-form label.inline{display:flex;align-items:center;gap:.4rem;margin-top:.4rem;font-size:.72rem;font-weight:400}
body[data-idle="0"] .pop-form>.field{margin-bottom:.7rem}
body[data-idle="0"] .pop-form .captcha{display:flex;align-items:center;gap:.6rem;margin-bottom:.5rem}
body[data-idle="0"] .pop-form .captcha-img{border:1px solid #d6d6d6;border-radius:3px;background:#fff}
body[data-idle="0"] .pop-form .captcha .btn.ghost{width:auto;height:38px}
body[data-idle="0"] .pop-form .links{margin:.7rem 0 0;text-align:center;font-size:.75rem;color:#555}
body[data-idle="0"] .pop-form .links a{color:#111;font-weight:700}

/* buttons: near-black, like the mockup */
body[data-idle="0"] .pop-form .btn:not(.ghost),body[data-idle="0"] #next,body[data-idle="0"] #reg-submit,body[data-idle="0"] #login-btn{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;width:100%;min-width:0;height:42px;padding:0 1rem;border:0;border-radius:3px;background:#1a1a1a;color:#fff;font-size:.85rem;font-weight:600;filter:none;cursor:pointer}
body[data-idle="0"] .pop-form .btn:not(.ghost):hover:not(:disabled),body[data-idle="0"] #next:hover:not(:disabled),body[data-idle="0"] #reg-submit:hover:not(:disabled){background:#000}
body[data-idle="0"] .pop-form .btn:disabled,body[data-idle="0"] #next:disabled,body[data-idle="0"] #reg-submit:disabled,body[data-idle="0"] #next:disabled:hover,body[data-idle="0"] #reg-submit:disabled:hover{background:#b5b8bb;color:#fff;cursor:not-allowed}
body[data-idle="0"] .pop-form .btn.ghost{height:42px;padding:0 1rem;border:1px solid #cfcfcf;border-radius:3px;background:#fff;color:#222;font-size:.8rem;font-weight:600}
body[data-idle="0"] .nav-row{display:flex;gap:.6rem;margin-top:1rem}
body[data-idle="0"] .nav-row #prev{flex:0 0 auto;width:auto}

/* ---------- Register: compact two-column steps, buttons always visible (desktop/tablet) ---------- */
@media(min-width:761px){
  body[data-idle="0"] .modal-box{max-height:94vh}
  body[data-idle="0"] .modal-box:has(#reg-form){max-width:900px;grid-template-columns:.8fr 1.2fr}
  body[data-idle="0"] .modal-box:has(#reg-form) .modal-form{padding:1.2rem 2rem 1rem}
  body[data-idle="0"] #reg-form h2{margin:0 0 .5rem;font-size:1.2rem}
  body[data-idle="0"] #reg-form .steps{margin:0 0 .6rem}
  body[data-idle="0"] #reg-form .step-title{margin:0 0 .6rem}
  body[data-idle="0"] #reg-form .grid{grid-template-columns:1fr 1fr;grid-auto-flow:dense;gap:.5rem .9rem}
  body[data-idle="0"] #reg-form .grid .date-field,body[data-idle="0"] #reg-form .grid #extother-field{grid-column:1/-1}
  body[data-idle="0"] #reg-form .field>label{margin-bottom:.15rem}
  body[data-idle="0"] #reg-form .field input:not([type="checkbox"]):not([type="hidden"]),body[data-idle="0"] #reg-form .field select{height:34px}
  body[data-idle="0"] #reg-form .captcha{gap:.4rem;margin-bottom:.3rem}
  body[data-idle="0"] #reg-form .captcha-img{width:130px;height:auto}
  body[data-idle="0"] #reg-form .captcha .btn.ghost{height:30px;padding:0 .6rem;font-size:.72rem}
  body[data-idle="0"] #reg-form .nav-row{position:sticky;bottom:0;z-index:2;margin-top:.7rem;padding:.6rem 0 0;background:#fff}
}

/* ---------- Responsive ---------- */
@media(max-width:900px){
  .cs-hero{grid-template-columns:1fr}
  .cs-hero__art{margin:0;min-height:280px;border-left:0;border-top:12px solid #8f1228;border-radius:0}
  .cs-footer__main{grid-template-columns:1fr 1fr}
}
@media(max-width:760px){
  body[data-idle="0"] .modal-box{grid-template-columns:1fr;grid-template-rows:150px auto;min-height:0;max-height:none}
  body[data-idle="0"] .modal-box .modal-art,body[data-idle="0"] .modal-box:has(#login-form) .modal-art,body[data-idle="0"] .modal-box:has(#reg-form) .modal-art{order:-1}
  body[data-idle="0"] .modal-art:not(.has-photo){display:none}
  body[data-idle="0"] .modal-form{padding:1.25rem;overflow:visible}
}
@media(max-width:520px){
  .cs-footer__main{grid-template-columns:1fr}
  .cs-btn{width:100%;justify-content:center}
}
