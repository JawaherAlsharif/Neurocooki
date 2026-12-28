<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<symbol id="flask" viewBox="0 0 60 80"><path d="M22 4h16M24 4v24L6 66a6 6 0 0 0 5 10h38a6 6 0 0 0 5-10L36 28V4" fill="#D1DDD1" stroke="#844F3F" stroke-width="3.5" stroke-linejoin="round"/><path d="M12 56h36l5 10a4 4 0 0 1-4 6H11a4 4 0 0 1-4-6z" fill="#E7A35A"/><circle cx="26" cy="46" r="3" fill="#FFF8EE"/><circle cx="34" cy="38" r="2" fill="#FFF8EE"/></symbol>
<symbol id="tube" viewBox="0 0 30 90"><rect x="6" y="2" width="18" height="84" rx="9" fill="#FFF8EE" stroke="#844F3F" stroke-width="3.5"/><rect x="9" y="44" width="12" height="38" rx="6" fill="#5A3153"/></symbol>
<symbol id="neuron" viewBox="0 0 120 120"><g fill="none" stroke="#E7A35A" stroke-width="4" stroke-linecap="round"><path d="M60 110C60 80 55 60 60 40M60 70C40 55 25 50 12 30M60 60C80 45 95 40 108 20M58 45C50 30 55 18 52 6"/></g><g fill="#E7A35A"><circle cx="12" cy="28" r="8"/><circle cx="108" cy="18" r="8"/><circle cx="52" cy="6" r="6"/></g><g fill="#FFCEA2"><circle cx="12" cy="28" r="3.5"/><circle cx="108" cy="18" r="3.5"/></g></symbol>
<symbol id="dripTop" viewBox="0 0 1200 60" preserveAspectRatio="none"><path d="M0 0H1200V18C1160 18 1150 50 1130 50S1105 22 1080 20 1040 40 1010 40 985 18 950 18 900 54 870 54 840 20 800 20 760 34 730 34 700 16 660 16 610 48 580 48 555 20 520 20 470 38 440 38 410 18 370 18 320 52 290 52 265 22 230 20 190 36 160 36 130 18 90 18 50 46 30 46 10 20 0 18Z"/></symbol>
<symbol id="eye" viewBox="0 0 24 24"><circle cx="10" cy="10" r="6.5" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M15 15l6 6" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/></symbol>
</svg>

@if (\App\Models\Setting::t('announcement'))<div class="ann">{{ \App\Models\Setting::t('announcement') }}</div>@endif
