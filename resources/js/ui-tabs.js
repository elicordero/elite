// Tabs widget: roving tabindex, keyboard activation and server-driven selection.
//
// The markup owns the initial state (the selected tab is server-rendered); this
// widget only keeps aria-selected, tabindex, panel visibility and the active
// class in sync while the page lives, and removes its document listener when
// the Alpine root is destroyed so Livewire morphs do not pile listeners up.
;(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiTabs', function (config) {
    config = config || {}

    var nameOf = function (tab) {
      return tab.getAttribute('data-ui-tab')
    }

    return {
      selected: config.selected || null,
      vertical: config.vertical === true,
      active: config.active || '',
      event: config.event || 'ui-tabs-select',

      init: function () {
        this.onSelect = this.handleSelect.bind(this)

        document.addEventListener(this.event, this.onSelect)
      },

      destroy: function () {
        document.removeEventListener(this.event, this.onSelect)
      },

      // The server selects a tab by dispatching an event with its name.
      handleSelect: function (event) {
        var detail = event.detail || {}
        var name = detail.name || (detail.tab && (detail.tab.name || detail.tab))

        if (typeof name === 'string' && name !== '') {
          this.select(name)
        }
      },

      tabs: function () {
        return Array.prototype.slice.call(this.$root.querySelectorAll('[role="tab"]'))
      },

      // Disabled tabs leave the keyboard loop, not just the visual state.
      enabled: function () {
        return Array.prototype.slice.call(this.$root.querySelectorAll('[role="tab"]:not([disabled])'))
      },

      select: function (name, focus) {
        var tab = this.$root.querySelector('[role="tab"][data-ui-tab="' + name + '"]')

        if (!tab || tab.disabled) {
          return
        }

        this.selected = name
        this.sync()

        if (focus) {
          tab.focus()
        }
      },

      sync: function () {
        var active = this.active.split(/\s+/).filter(Boolean)
        var selected = this.selected

        this.tabs().forEach(function (tab) {
          var isSelected = nameOf(tab) === selected

          tab.setAttribute('aria-selected', isSelected ? 'true' : 'false')
          tab.setAttribute('tabindex', isSelected && !tab.disabled ? '0' : '-1')

          active.forEach(function (className) {
            tab.classList.toggle(className, isSelected)
          })
        })

        Array.prototype.slice.call(this.$root.querySelectorAll('[data-ui-tab-panel]')).forEach(function (panel) {
          var isSelected = panel.getAttribute('data-ui-tab-panel') === selected

          if (!isSelected) {
            panel.hidden = true
            panel.classList.remove('opacity-100', 'translate-y-0')
            panel.classList.add('opacity-0', 'translate-y-0.5')

            return
          }

          panel.hidden = false

          // A hidden panel renders at opacity 0; flush that frame so the fade
          // and the 2px rise have a start value to transition from.
          if (!panel.classList.contains('opacity-100')) {
            panel.offsetWidth
            panel.classList.remove('opacity-0', 'translate-y-0.5')
            panel.classList.add('opacity-100', 'translate-y-0')
          }
        })
      },

      next: function () {
        this.step(1)
      },

      prev: function () {
        this.step(-1)
      },

      first: function () {
        this.jump(0)
      },

      last: function () {
        this.jump(-1)
      },

      step: function (delta) {
        var names = this.enabled().map(nameOf)
        var index = names.indexOf(this.selected)

        if (index === -1) {
          index = delta > 0 ? -1 : 0
        }

        this.jump(index + delta)
      },

      jump: function (index) {
        var names = this.enabled().map(nameOf)

        if (!names.length) {
          return
        }

        this.select(names[(index + names.length) % names.length], true)
      },

      onKeydown: function (event) {
        var key = event.key
        var horizontal = !this.vertical

        if ((horizontal && key === 'ArrowRight') || (!horizontal && key === 'ArrowDown')) {
          event.preventDefault()
          this.next()
        } else if ((horizontal && key === 'ArrowLeft') || (!horizontal && key === 'ArrowUp')) {
          event.preventDefault()
          this.prev()
        } else if (key === 'Home') {
          event.preventDefault()
          this.first()
        } else if (key === 'End') {
          event.preventDefault()
          this.last()
        }
      },
    }
  })
})()
