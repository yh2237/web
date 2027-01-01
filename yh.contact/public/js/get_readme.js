document.addEventListener("DOMContentLoaded", () => {
    const target = document.getElementById("profile-readme");

    if (!target) {
        return;
    }

    fetch("/data/README.local.md", { cache: "no-cache" })
        .then((res) => {
            if (!res.ok) {
                throw new Error(`README fetch failed: ${res.status}`);
            }
            return res.text();
        })
        .then((md) => {
            if (!window.marked?.parse || !window.DOMPurify?.isSupported) {
                target.textContent = md;
                return;
            }
            const fragment = window.DOMPurify.sanitize(window.marked.parse(md), {
                USE_PROFILES: { html: true },
                FORBID_TAGS: ["style", "form", "input", "button"],
                FORBID_ATTR: ["style"],
                RETURN_DOM_FRAGMENT: true,
            });
            target.replaceChildren(fragment);
        })
        .catch(() => {
            target.textContent = "READMEの読み込みに失敗しました (´・ω・｀)";
        });
});
