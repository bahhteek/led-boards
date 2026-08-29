document.addEventListener("click", (event) => {
  if (!(event.target instanceof Element)) {
    return;
  }

  const filter = event.target.closest(".case-filter");
  if (!filter) {
    return;
  }

  const filterRow = filter.closest(".case-filters, .case-filter-row");
  if (filterRow) {
    filterRow.querySelectorAll(".case-filter").forEach((btn) => btn.classList.remove("active"));
  } else {
    document.querySelectorAll(".case-filter").forEach((btn) => btn.classList.remove("active"));
  }
  filter.classList.add("active");

  const slugRaw = filter.getAttribute("data-led-market");
  const slug = slugRaw && slugRaw.trim() !== "" ? slugRaw.trim() : "";

  const applyMarketFilter = (root, selector) => {
    if (!root) {
      return;
    }
    root.querySelectorAll(selector).forEach((card) => {
      if (!slug) {
        card.hidden = false;
        return;
      }

      const raw = card.getAttribute("data-led-market") || "";
      const slugs = raw.trim().split(/\s+/).filter(Boolean);
      card.hidden = !slugs.includes(slug);
    });
  };

  const caseGrid = document.querySelector("#projects .case-grid");
  if (caseGrid) {
    applyMarketFilter(caseGrid, ".case-card");
  }

  const showcaseGrid = document.querySelector("#case-list .case-showcase-grid");
  if (showcaseGrid) {
    applyMarketFilter(showcaseGrid, "a.case-showcase-card");
  }
});

const menuToggle = document.querySelector(".menu-toggle");
const mainNav = document.querySelector(".main-nav");
const solutionItems = document.querySelectorAll(".solution-item");
const selectorTabs = document.querySelectorAll(".selector-tab");
const selectorPanels = document.querySelectorAll(".selector-content");
const requestForms = document.querySelectorAll(".request-form");

if (menuToggle && mainNav) {
  menuToggle.addEventListener("click", () => {
    const isOpen = mainNav.classList.toggle("is-open");

    menuToggle.setAttribute("aria-expanded", String(isOpen));
    document.body.classList.toggle("menu-open", isOpen);
  });

  mainNav.addEventListener("click", (event) => {
    if (event.target.tagName !== "A") {
      return;
    }

    mainNav.classList.remove("is-open");
    menuToggle.setAttribute("aria-expanded", "false");
    document.body.classList.remove("menu-open");
  });
}

solutionItems.forEach((item) => {
  item.addEventListener("click", () => {
    solutionItems.forEach((currentItem) => currentItem.classList.remove("active"));
    item.classList.add("active");
  });
});

selectorTabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    const target = tab.dataset.target;

    selectorTabs.forEach((currentTab) => currentTab.classList.remove("active"));
    selectorPanels.forEach((panel) => {
      panel.classList.toggle("active", panel.dataset.panel === target);
    });

    tab.classList.add("active");
  });
});

requestForms.forEach((requestForm) => {
  requestForm.addEventListener("submit", (event) => {
    event.preventDefault();

    const button = requestForm.querySelector("button");
    const initialText = button.textContent;
    const status = requestForm.querySelector(".form-status");
    const formData = new FormData(requestForm);

    button.textContent = "Отправляем...";
    button.disabled = true;

    if (typeof ledProForms === "undefined") {
      button.textContent = "Заявка отправлена";

      setTimeout(() => {
        button.textContent = initialText;
        button.disabled = false;
        requestForm.reset();
      }, 1800);

      return;
    }

    formData.append("action", "led_pro_submit_lead");
    formData.append("nonce", ledProForms.nonce);

    fetch(ledProForms.ajaxUrl, {
      method: "POST",
      body: formData,
      credentials: "same-origin",
    })
      .then((response) => response.json())
      .then((data) => {
        if (!data.success) {
          throw new Error(data.data?.message || "Не удалось отправить заявку");
        }

        button.textContent = data.data?.message || "Заявка отправлена";
        if (status) {
          status.textContent = "Мы получили заявку и свяжемся с вами.";
        }
        requestForm.reset();
      })
      .catch((error) => {
        button.textContent = initialText;
        if (status) {
          status.textContent = error.message;
        }
      })
      .finally(() => {
        setTimeout(() => {
          button.textContent = initialText;
          button.disabled = false;
        }, 1800);
      });
  });
});
