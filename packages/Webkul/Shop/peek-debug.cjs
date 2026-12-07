const { chromium } = require('playwright');
(async () => {
  const b = await chromium.launch();
  const p = await (await b.newContext({ viewport: { width: 1600, height: 1200 } })).newPage();
  await p.goto('http://127.0.0.1:8000/poll/test-poll?verified=peek@example.com');
  await p.waitForTimeout(2000);
  await p.evaluate(() => {
    [...document.querySelectorAll('.cursor-pointer')].find(e => e.textContent.trim() === 'Options')?.click();
    document.querySelector('input[name="option_id"]').checked = true;
    document.querySelector('input[name="option_id"]').dispatchEvent(new Event('change', { bubbles: true }));
  });
  await p.waitForTimeout(800);
  console.log(await p.evaluate(() => {
    const peek = document.getElementById('newsletter-sad-peek');
    if (! peek) return 'no peek element';
    const cs = getComputedStyle(peek);
    const r = peek.getBoundingClientRect();
    return { src: peek.src.slice(-20), opacity: cs.opacity, top: r.top, right: r.right, w: r.width, h: r.height, display: cs.display, z: cs.zIndex };
  }));
  await p.screenshot({ path: '/tmp/dbg.png', clip: { x: 400, y: 300, width: 800, height: 500 } });
  await b.close();
})();
