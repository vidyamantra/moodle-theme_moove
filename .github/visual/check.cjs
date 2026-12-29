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
        const info = {name, mode: await mode(), role: name === 'disabled' ? 'guest' : 'admin',
            deviceDark: await page.evaluate(() => matchMedia('(prefers-color-scheme: dark)').matches),
            viewport: page.viewportSize(), data};
        fs.writeFileSync('pictures/' + name + '.json', JSON.stringify(info));
        await page.screenshot({path: 'pictures/' + name + '.png'});
        console.log(name, info.mode);
    }
    try {
        assert.equal(site.choice, null);
        assert.equal(site.defaultmode, 'dark');
        await visit('/login/index.php');
        await page.fill('#username', 'admin');
        await page.fill('#password', process.env.VISUAL_PASSWORD);
        await Promise.all([page.waitForURL(url => !url.pathname.startsWith('/login/')), page.click('#loginbtn')]);
        const course = '/course/view.php?id=' + site.course;
        await visit(course);
        await capture('default');
        assert.equal(await mode(), 'dark');
        for (const scheme of ['dark', 'light']) {
            await visit(course);
            if (await mode() !== scheme) {
                await page.click('#colourmode-menu-toggle');
                await page.click('[data-action=set-colourmode][data-colourmode=' + scheme + ']');
                await page.waitForTimeout(1500);
            }
            assert.equal(await mode(), scheme);
            await page.click('.btn-footer-popover');
            await page.waitForSelector('.popover.footer .footer-section');
            await capture(scheme + '-footer');
            await page.click('.btn-footer-popover');
            const drawer = page.locator('#theme_boost-drawers-courseindex');
            if (!await drawer.evaluate(el => el.classList.contains('show'))) {
                await page.click('[data-target=theme_boost-drawers-courseindex]:visible');
            }
            await drawer.locator('[data-action=closedrawer]').waitFor();
            await capture(scheme + '-index');
            await visit('/mod/page/view.php?id=' + site.activity);
            await capture(scheme + '-activity');
            await visit(course);
            if (!await page.locator('body').evaluate(el => el.classList.contains('editing'))) {
                await page.click('.editmode-switch-form input[type=checkbox]');
                await page.waitForTimeout(2500);
            }
            await page.click('[data-for=enableBulk]');
            await page.waitForSelector('#sticky-footer');
            await capture(scheme + '-bulk');
        }
        execFileSync('php', ['site/admin/cli/cfg.php','--component=theme_moove','--name=enablecolourmodes','--set=0']);
        const setting = execFileSync('php', ['site/admin/cli/cfg.php','--component=theme_moove','--name=enablecolourmodes']);
        assert.equal(setting.toString().trim(), '0');
        await page.context().clearCookies();
        await page.emulateMedia({ colorScheme: 'dark' });
        await visit('/');
        await capture('disabled');
        assert.notEqual(await mode(), 'dark');
    } finally {
        await browser.close();
    }
}
main().catch(error => { console.error(error.message); process.exitCode = 1; });
