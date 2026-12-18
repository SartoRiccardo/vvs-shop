import { test, expect } from "@playwright/test";

// Repro: unsubscribed voter on the local sanae-vs-sagume poll —
// submit button dead ("clickable but nothing happens").
// Fresh email per run: a prior run's newsletter "yes" would otherwise
// leave the voter subscribed and skip the question under test.
const VOTER = `pw-repro-${Date.now()}@example.com`;

test("unsubscribed voter: pick option + newsletter yes, submit registers vote", async ({ page }) => {
    await page.goto(`http://localhost/poll/sanae-vs-sagume?verified=${VOTER}`);

    const form = page.locator("#poll-vote-form");
    await expect(form).toBeVisible();

    const submit = page.locator("#poll-vote-submit");
    await expect(submit).toBeDisabled();

    await page.locator('#poll-vote-form input[name="option_id"]').first().check();
    await page.locator('#poll-vote-form input[name="newsletter_choice"]').first().check();

    await expect(submit).toBeEnabled();

    await submit.click();

    // Scoped: debugbar's dump widget repeats the copy text locally.
    await expect(page.locator("main").getByText("vote has been registered")).toBeVisible({ timeout: 15_000 });
});

import { readFileSync } from "fs";

// Subscribed voter: no newsletter question, vote registers. Seeds the
// subscriber through the local-only LocalApi (token from the root .env).
test("subscribed voter: no newsletter question, submit registers vote", async ({ page, request }) => {
    const token = readFileSync("../../../.env", "utf8").match(/^LOCAL_API_TOKEN=(.+)$/m)?.[1];
    test.skip(!token, "LOCAL_API_TOKEN not set");

    const email = `pw-sub-${Date.now()}@example.com`;

    const res = await request.post("http://localhost/api/local/subscribers", {
        headers: { Authorization: `Bearer ${token}` },
        data: { email, is_subscribed: true },
    });
    expect(res.ok()).toBeTruthy();

    await page.goto(`http://localhost/poll/sanae-vs-sagume?verified=${email}`);

    const form = page.locator("#poll-vote-form");
    await expect(form).toBeVisible();
    await expect(form.locator('input[name="newsletter_choice"]')).toHaveCount(0);

    const submit = page.locator("#poll-vote-submit");
    await expect(submit).toBeDisabled();

    await form.locator('input[name="option_id"]').first().check();
    await expect(submit).toBeEnabled();
    await submit.click();

    // Scoped: debugbar's dump widget repeats the copy text locally.
    await expect(page.locator("main").getByText("vote has been registered")).toBeVisible({ timeout: 15_000 });
});

test("unsubscribed voter declining the newsletter still registers the vote", async ({ page }) => {
    const email = `pw-no-${Date.now()}@example.com`;

    await page.goto(`http://localhost/poll/sanae-vs-sagume?verified=${email}`);

    const form = page.locator("#poll-vote-form");
    await expect(form).toBeVisible();

    await form.locator('input[name="option_id"]').first().check();
    await form.locator('input[name="newsletter_choice"][value="no"]').check();

    const submit = page.locator("#poll-vote-submit");
    await expect(submit).toBeEnabled();
    await submit.click();

    await expect(page.locator("main").getByText("vote has been registered")).toBeVisible({ timeout: 15_000 });
});

test("a voter who already voted sees the reveal, not the form", async ({ page }) => {
    const email = `pw-again-${Date.now()}@example.com`;

    await page.goto(`http://localhost/poll/sanae-vs-sagume?verified=${email}`);

    const form = page.locator("#poll-vote-form");
    await form.locator('input[name="option_id"]').first().check();
    await form.locator('input[name="newsletter_choice"][value="no"]').check();
    await page.locator("#poll-vote-submit").click();

    await expect(page.locator("main").getByText("vote has been registered")).toBeVisible({ timeout: 15_000 });

    // reload: poll branch switches from vote form to personal reveal
    await page.reload();
    await expect(page.locator("#poll-vote-form")).toHaveCount(0);
    await expect(page.locator("main").getByText("vote has been registered")).toBeVisible();
});
