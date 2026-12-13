// Laravel UI menu widget.
//
// Menu button behavior for the dropdown: open state, roving focus, arrow keys,
// Escape, Tab and outside click. The panel itself is rendered by Blade; this
// widget owns only the state and the focus movement.
//
// It registers through the shared runtime (ui.js) so Alpine receives it during
// "livewire:init". This file never starts Alpine and imports nothing.
(function () {
  if (!window.Ui) {
    return
  }

  // A panel grows from the edge next to its trigger, so the slide comes from
  // the opposite side of the placement; the stylesheet owns the timing. Mirrors
  // the classes the Blade panels render, so a panel built at runtime resolves
  // the same motion instead of one hard-coded direction.
  var motion = {
    top: ['ui-slide-in-bottom', 'ui-slide-out-bottom'],
    right: ['ui-slide-in-left', 'ui-slide-out-left'],
    bottom: ['ui-slide-in-top', 'ui-slide-out-top'],
    left: ['ui-slide-in-right', 'ui-slide-out-right'],
  }

  window.Ui.register('uiMenu', function (config) {
    config = config || {}

    return {
      open: false,
      position: config.position || 'bottom',
      panelId: config.panelId || null,

      directionClass: function (phase) {
        var pair = motion[this.position] || motion.bottom

        return phase === 'leave' ? pair[1] : pair[0]
      },

      init: function () {
        this.onOutside = this.closeOnOutside.bind(this)
        this.onKey = this.handleKeydown.bind(this)
      },

      // Enabled items only; disabled entries stay in the DOM but are skipped.
      items: function () {
        var panel = this.$refs.panel

        if (!panel) {
          return []
        }

        return Array.prototype.slice
          .call(panel.querySelectorAll('[role="menuitem"]'))
          .filter(function (item) {
            return item.getAttribute('aria-disabled') !== 'true'
          })
      },

      toggle: function () {
        if (this.open) {
          this.close(true)
        } else {
          this.openMenu()
        }
      },

      openMenu: function () {
        if (this.open) {
          return
        }

        this.open = true
        this.listen()

        var items = this.items()
        var target = this.position === 'top' ? items[items.length - 1] : items[0]

        if (target) {
          this.$nextTick(function () {
            target.focus()
          })
        }
      },

      close: function (returnFocus) {
        if (!this.open) {
          return
        }

        this.open = false
        this.unlisten()

        if (returnFocus && this.$refs.trigger) {
          this.$refs.trigger.focus()
        }
      },

      // Selecting an enabled item dismisses the menu; disabled ones are inert.
      select: function (event) {
        var item = event.target.closest ? event.target.closest('[role="menuitem"]') : null

        if (!item) {
          return
        }

        if (item.getAttribute('aria-disabled') === 'true') {
          event.preventDefault()

          return
        }

        this.close(true)
      },

      next: function () {
        var items = this.items()

        if (!items.length) {
          return
        }

        var index = items.indexOf(document.activeElement)
        items[index < 0 ? 0 : (index + 1) % items.length].focus()
      },

      prev: function () {
        var items = this.items()

        if (!items.length) {
          return
        }

        var index = items.indexOf(document.activeElement)
        items[index <= 0 ? items.length - 1 : index - 1].focus()
      },

      first: function () {
        var items = this.items()

        if (items.length) {
          items[0].focus()
        }
      },

      last: function () {
        var items = this.items()

        if (items.length) {
          items[items.length - 1].focus()
        }
      },

      closeOnOutside: function (event) {
        var panel = this.$refs.panel
        var trigger = this.$refs.trigger

        if (panel && panel.contains(event.target)) {
          return
        }

        if (trigger && trigger.contains(event.target)) {
          return
        }

        this.close(false)
      },

      handleKeydown: function (event) {
        if (!this.open) {
          return
        }

        switch (event.key) {
          case 'Escape':
            event.preventDefault()
            this.close(true)
            break
          case 'Tab':
            this.close(false)
            break
          case 'ArrowDown':
            event.preventDefault()
            this.next()
            break
          case 'ArrowUp':
            event.preventDefault()
            this.prev()
            break
          case 'Home':
            event.preventDefault()
            this.first()
            break
          case 'End':
            event.preventDefault()
            this.last()
            break
        }
      },

      listen: function () {
        document.addEventListener('click', this.onOutside)
        document.addEventListener('keydown', this.onKey)
      },

      unlisten: function () {
        document.removeEventListener('click', this.onOutside)
        document.removeEventListener('keydown', this.onKey)
      },

      destroy: function () {
        this.close(false)
      },
    }
  })
})()
