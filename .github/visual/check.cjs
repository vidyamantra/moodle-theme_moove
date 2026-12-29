const { chromium } = require('playwright');
const { execFileSync } = require('node:child_process');
const fs = require('node:fs');
const assert = require('node:assert/strict');
const site = JSON.parse(fs.readFileSync('pictures/fixture.json'));
const origin = 'http://127.0.0.1:8181';

async function main() {
    const browser = await chromium.launch({ channel: 'chrome' });
    const page = await browser.newPage({ viewport: { width: 1440, height: 900 }, colorScheme: 'light' });
    page.setDefaultTimeout(15000);
    await page.route('**/*', route => {
        const url = new URL(route.request().url());
        return url.origin === origin ? route.continue() : route.abort();
    });
    const mode = () => page.locator('html').getAttribute('data-bs-theme');
    async function visit(path) {
        await page.goto(origin + path, {timeout: 90000});
        await page.waitForTimeout(1200);
        const end = page.locator('button[data-role=end]:visible').first();
        if (await end.isVisible()) await end.click();
    }
    async function capture(name) {
        await page.waitForTimeout(600);
        const data = await page.evaluate(() => {
            const nodes = document.querySelectorAll(
                'body,.popover.footer,.popover.footer .footer-section,.popover.footer a,' +
                '#sticky-footer,.btn-footer-popover,[data-action=closedrawer],.activity-navigation'
            );
            return [...nodes].filter(node => node.offsetWidth).map(node => {
                const style = getComputedStyle(node);
                return {tag: node.tagName, classes: node.className, background: style.backgroundColor,
                    color: style.color, textLength: node.innerText.trim().length};
            });
        });
        const info = {name, mode: await mode(), role: 'guest',
            deviceDark: await page.evaluate(() => matchMedia('(prefers-color-scheme: dark)').matches),
            path: new URL(page.url()).pathname, viewport: page.viewportSize(), data};
        fs.writeFileSync('pictures/' + name + '.json', JSON.stringify(info));
        await page.screenshot({path: 'pictures/' + name + '.png'});
        console.log(name, info.mode);
    }
    try {
        assert.equal(site.defaultmode, 'auto');
        assert.equal(site.enabled, '0');
        await page.emulateMedia({ colorScheme: 'dark' });
        await visit('/');
        await capture('disabled');
        assert.equal(new URL(page.url()).pathname, '/');
        assert.equal(await page.locator('body#page-site-index').count(), 1);
        assert.notEqual(await mode(), 'dark');
        const args = ['site/admin/cli/cfg.php','--component=theme_moove','--name=enablecolourmodes'];
        execFileSync('php', [...args, '--set=1']);
        assert.equal(execFileSync('php', args).toString().trim(), '1');
        for (const scheme of ['dark', 'light']) {
            await page.context().clearCookies();
            await page.emulateMedia({ colorScheme: scheme });
            await visit('/');
            await capture('system-' + scheme);
            assert.equal(await page.locator('body#page-site-index').count(), 1);
            assert.equal(await mode(), scheme);
        }
    } finally {
        await browser.close();
    }
}
main().catch(error => { console.error(error.message); process.exitCode = 1; });
