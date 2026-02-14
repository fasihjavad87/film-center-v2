class SimpleTabs {
  constructor(container, options = {}) {
    this.container = container;
    this.buttons = container.querySelectorAll('[data-tab]');
    this.panels = container.querySelectorAll('[data-tab-panel]');

    this.settings = {
      activeClass: 'is-active',
      animation: true,
      duration: 200,
      ...options
    };

    this.init();
  }

  init() {
    // Initial state
    this.activate(
      this.buttons[0]?.dataset.tab
    );

    this.buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        this.activate(btn.dataset.tab);
      });
    });
  }

  activate(tabName) {
    // Buttons
    this.buttons.forEach(btn => {
      btn.classList.toggle(
        this.settings.activeClass,
        btn.dataset.tab === tabName
      );
    });

    // Panels
    this.panels.forEach(panel => {
      const isActive = panel.dataset.tabPanel === tabName;
      panel.classList.toggle(this.settings.activeClass, isActive);

      if (this.settings.animation) {
        panel.style.display = isActive ? 'block' : 'none';
        panel.style.opacity = isActive ? 1 : 0;
        panel.style.transition = `opacity ${this.settings.duration}ms`;
      } else {
        panel.style.display = isActive ? 'block' : 'none';
      }
    });
  }
}
