const themeButton = document.querySelector("[data-theme-toggle]");
const root = document.documentElement;

function updateThemeButton(theme) {
    if (!themeButton) return;

    const nextTheme = theme === "dark" ? "light" : "dark";
    themeButton.setAttribute("aria-label", `Switch to ${nextTheme} mode`);
    themeButton.setAttribute("title", `Switch to ${nextTheme} mode`);

    const label = themeButton.querySelector(".theme-label");
    if (label) label.textContent = nextTheme === "dark" ? "Dark" : "Light";
}

updateThemeButton(root.dataset.theme || "light");

themeButton?.addEventListener("click", () => {
    const theme = root.dataset.theme === "dark" ? "light" : "dark";
    root.dataset.theme = theme;
    window.localStorage.setItem("shagalni-theme", theme);
    updateThemeButton(theme);
});

const menuButton = document.querySelector("[data-menu-toggle]");
const mobileNavigation = document.querySelector("[data-mobile-nav]");

menuButton?.addEventListener("click", () => {
    const isOpen = menuButton.getAttribute("aria-expanded") === "true";
    const nextOpen = !isOpen;
    menuButton.setAttribute("aria-expanded", String(nextOpen));
    menuButton.setAttribute(
        "aria-label",
        nextOpen ? "Close navigation" : "Open navigation",
    );
    if (menuButton.classList.contains("portal-menu-toggle")) {
        menuButton.textContent = nextOpen ? "Close" : "Menu";
    }
    mobileNavigation?.classList.toggle("is-open", nextOpen);
});

mobileNavigation?.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
        mobileNavigation.classList.remove("is-open");
        menuButton?.setAttribute("aria-expanded", "false");
        menuButton?.setAttribute("aria-label", "Open navigation");
        if (menuButton?.classList.contains("portal-menu-toggle")) {
            menuButton.textContent = "Menu";
        }
    });
});

const navigationLinks = [...document.querySelectorAll("[data-nav-link]")];
const navigationSections = navigationLinks
    .map((link) => document.querySelector(link.getAttribute("href")))
    .filter(Boolean);

function setActiveNavigation(id) {
    navigationLinks.forEach((link) => {
        const isActive = link.getAttribute("href") === `#${id}`;
        link.classList.toggle("is-active", isActive);

        if (isActive) link.setAttribute("aria-current", "location");
        else link.removeAttribute("aria-current");
    });
}

navigationLinks.forEach((link) => {
    link.addEventListener("click", () => {
        const targetId = link.getAttribute("href")?.slice(1);
        if (targetId) setActiveNavigation(targetId);

        link.classList.remove("is-clicking");
        requestAnimationFrame(() => link.classList.add("is-clicking"));
        window.setTimeout(() => link.classList.remove("is-clicking"), 450);
    });
});

if (window.location.hash) setActiveNavigation(window.location.hash.slice(1));
window.addEventListener("hashchange", () =>
    setActiveNavigation(window.location.hash.slice(1)),
);

if (navigationSections.length && "IntersectionObserver" in window) {
    const navigationObserver = new IntersectionObserver(
        (entries) => {
            const visibleSection = entries
                .filter((entry) => entry.isIntersecting)
                .sort(
                    (first, second) =>
                        second.intersectionRatio - first.intersectionRatio,
                )[0];

            if (visibleSection) setActiveNavigation(visibleSection.target.id);
        },
        { threshold: [0.12, 0.35, 0.6], rootMargin: "-20% 0px -58%" },
    );

    navigationSections.forEach((section) =>
        navigationObserver.observe(section),
    );
}

const revealElements = document.querySelectorAll("[data-reveal]");

if (revealElements.length) {
    revealElements.forEach((element) => {
        const delay = Number(element.dataset.revealDelay || 0);
        element.style.setProperty("--reveal-delay", `${delay}ms`);
    });

    const revealImmediately = window.matchMedia(
        "(prefers-reduced-motion: reduce)",
    ).matches;

    if (revealImmediately || !("IntersectionObserver" in window)) {
        revealElements.forEach((element) =>
            element.classList.add("is-visible"),
        );
    } else {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.12, rootMargin: "0px 0px -48px" },
        );

        revealElements.forEach((element) => revealObserver.observe(element));
    }
}

/* ---------- Auth pages: password visibility ---------- */
document.addEventListener("click", (event) => {
    const portalToggle = event.target.closest("[data-portal-password-toggle]");
    if (portalToggle) {
        const input = portalToggle
            .closest(".portal-field__control-wrap")
            ?.querySelector("[data-portal-password-input]");
        if (!input) return;

        const show = input.type === "password";
        input.type = show ? "text" : "password";
        portalToggle.textContent = show ? "Hide" : "Show";
        portalToggle.setAttribute("aria-pressed", String(show));
        return;
    }

    const toggle = event.target.closest("[data-password-toggle]");
    if (!toggle) return;

    const input = toggle
        .closest(".registration-control-wrap")
        ?.querySelector("[data-password-input]");
    if (!input) return;

    const show = input.type === "password";
    input.type = show ? "text" : "password";
    toggle.setAttribute("aria-pressed", String(show));
});

/* ---------- Auth pages: two-step company registration ---------- */
const stepsForm = document.querySelector("[data-steps-form]");

if (stepsForm) {
    stepsForm.classList.add("is-enhanced");

    const panels = [...stepsForm.querySelectorAll("[data-step-panel]")];
    const indicators = [...document.querySelectorAll("[data-step-indicator]")];
    let current = Number(stepsForm.dataset.initialStep || 1);

    const showStep = (step, { focus = true } = {}) => {
        current = step;

        panels.forEach((panel) => {
            panel.hidden = Number(panel.dataset.stepPanel) !== step;
        });

        indicators.forEach((item) => {
            const number = Number(item.dataset.stepIndicator);
            item.classList.toggle("is-active", number === step);
            item.classList.toggle("is-done", number < step);
        });

        if (focus) {
            const active = panels.find(
                (panel) => Number(panel.dataset.stepPanel) === step,
            );
            active
                ?.querySelector("input, textarea")
                ?.focus({ preventScroll: true });
        }
    };

    const goNext = () => {
        for (const field of panels[0].querySelectorAll("input")) {
            if (!field.reportValidity()) return;
        }

        showStep(2);
    };

    stepsForm
        .querySelector("[data-step-next]")
        ?.addEventListener("click", goNext);
    stepsForm
        .querySelector("[data-step-prev]")
        ?.addEventListener("click", () => showStep(1));

    // Enter on step 1 continues instead of submitting a half-filled form.
    stepsForm.addEventListener("keydown", (event) => {
        if (
            event.key === "Enter" &&
            current === 1 &&
            event.target.tagName === "INPUT"
        ) {
            event.preventDefault();
            goNext();
        }
    });

    showStep(current, { focus: false });
}
