// Uses the Playwright already installed by Weekly Site Audit. No form submissions.
import assert from 'node:assert/strict';
const playwright = await import(process.env.PLAYWRIGHT_MODULE || 'playwright');
const {chromium} = playwright.default || playwright;
const base = process.argv[2] || 'http://localhost:8787';
const browser = await chromium.launch({headless:true, ...(process.env.CHROME_PATH ? {executablePath:process.env.CHROME_PATH} : {})});
const viewports = [[320,568],[375,667],[393,852],[430,932],[768,900],[1440,900],[320,360],[393,400],[768,320]];
const destinations = ['businesses-projects','digital-products','tools-resources','links','merch','about','contact'];
try {
  for (const [width,height] of viewports) {
    const context = await browser.newContext({viewport:{width,height},reducedMotion:'reduce'});
    const page = await context.newPage(); const errors=[];
    page.on('pageerror',error=>errors.push(error.message));
    await page.goto(base+'/links/',{waitUntil:'networkidle'});
    const toggle = page.locator('.menu-toggle'), nav = page.locator('#site-navigation');
    assert(!await nav.isVisible(),'Closed menu is not in the keyboard order');
    await toggle.focus(); await page.keyboard.press('Enter');
    assert.equal(await toggle.getAttribute('aria-expanded'),'true');
    assert.equal(await nav.locator('.menu-group').count(),3);
    assert.equal(await nav.locator('a').count(),8);
    for(const slug of destinations) assert.equal(await nav.locator(`a[href$="/${slug}/"]`).count(),1,slug+' is discoverable');
    assert.equal(await nav.locator('a[aria-current="page"]').textContent(),'Austin’s Links');
    const vault=nav.locator('a').first();
    assert.equal(new URL(await vault.getAttribute('href')).searchParams.get('utm_content'),'links_navigation');
    assert((await vault.textContent()).includes('external website'));
    // Actual Tab traversal must scroll every link into the visible panel, including short screens.
    for(let i=0;i<8;i++) {
      await page.keyboard.press('Tab');
      assert(await nav.locator('a').nth(i).evaluate(el=>el===document.activeElement && el.matches(':focus-visible')));
      const bounds=await nav.locator('a').nth(i).boundingBox();
      const headerBottom=await page.locator('.site-header').evaluate(el=>el.getBoundingClientRect().bottom);
      assert(bounds.y>=headerBottom-1 && bounds.y+bounds.height<=height+1,`${width}x${height}: focused item ${i} is visible`);
      assert(bounds.height>=44,'Tap target is at least 44px');
    }
    await page.keyboard.press('Escape');
    assert.equal(await toggle.getAttribute('aria-expanded'),'false');
    assert(await toggle.evaluate(el=>el===document.activeElement),'Escape restores trigger focus');
    await toggle.click(); await page.setViewportSize({width,height:height+10});
    assert.equal(await toggle.getAttribute('aria-expanded'),'true','Browser chrome/height changes do not close the menu');
    await page.locator('#primary-menu a').last().focus(); await page.keyboard.press('Tab');
    assert(!await nav.isVisible(),'Tab leaving closes the disclosure without trapping focus');
    await toggle.click(); await page.locator('.site-branding a').last().focus();
    assert(!await nav.isVisible(),'Focus outside closes the panel');
    await toggle.click(); await vault.focus(); await page.setViewportSize({width:width+1,height});
    await page.waitForFunction(()=>document.querySelector('.menu-toggle').getAttribute('aria-expanded')==='false');
    assert(!await nav.isVisible()); assert(await toggle.evaluate(el=>el===document.activeElement),'Resize never strands focus in hidden navigation');
    assert(!await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),'No horizontal overflow');
    assert.deepEqual(errors,[]);
    await context.close();
  }
  for(const width of [320,768,1440]) {
    const context=await browser.newContext({javaScriptEnabled:false,viewport:{width,height:400}});
    const page=await context.newPage(); await page.goto(base+'/links/');
    assert.equal(await page.locator('#primary-menu a:visible').count(),8);
    assert.equal(await page.locator('.site-header').evaluate(el=>getComputedStyle(el).position),'static');
    assert.equal(await page.locator('#site-navigation').evaluate(el=>getComputedStyle(el).maxHeight),'none');
    await page.locator('#primary-menu a[href$="/tools-resources/"]').click();
    assert.equal(new URL(page.url()).pathname,'/tools-resources/');
    assert(!await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth));
    await context.close();
  }
  console.log('PASS: eight destinations in three groups, nine viewport/height combinations, real Tab traversal, focus recovery, native no-JS navigation and no overflow.');
} finally { await browser.close(); }
