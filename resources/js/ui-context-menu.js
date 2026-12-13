// Laravel UI context menu widget.
//
// A pointer-anchored menu that reuses the established menu contract: roles come
// from Blade, this widget owns the popover, the position, focus movement and
// dismissal. Coordinates are clamped to the viewport, so a right-click near an
// edge keeps the whole panel visible.
//
// It registers through the shared runtime (ui.js), imports nothing and never
// starts Alpine.
(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiContextMenu', function () {
    var margin = 4

    return {
      open: false,

      init: function () {
        this.onOutside = this.closeOnOutside.bind(this)
        this.onScroll = this.closeOnScroll.bind(this)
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

      openAt: function (x, y) {
        var panel = this.$refs.panel

        if (!panel) {
          return
        }

        this.open = true
        panel.classList.remove('hidden')
        panel.style.left = x + 'px'
        panel.style.top = y + 'px'

        if (typeof panel.showPopover === 'function') {
          panel.showPopover()
        }

        // Measured after the panel is rendered, so width and height are real.
        this.place(x, y)
        this.listen()

        var item = this.items()[0]

        if (item) {
          item.focus()
        }
      },

      place: function (x, y) {
        var panel = this.$refs.panel
        var maxLeft = Math.max(margin, window.innerWidth - panel.offsetWidth - margin)
        var maxTop = Math.max(margin, window.innerHeight - panel.offsetHeight - margin)

        panel.style.left = Math.min(Math.max(x, margin), maxLeft) + 'px'
        panel.style.top = Math.min(Math.max(y, margin), maxTop) + 'px'
      },

      // Keyboard opening anchors to the trigger area instead of the pointer.
      openFromKeyboard: function (event) {
        if (event.key !== 'ContextMenu' && !(event.shiftKey && event.key === 'F10')) {
          return
        }

        var area = this.$refs.area

        if (!area) {
          return
        }

        event.preventDefault()

        var rect = area.getBoundingClientRect()
        this.openAt(rect.left, rect.bottom)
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

      handleKeydown: function (event) {
        if (!this.open) {
          return
        }

        switch (event.key) {
          case 'Escape':
            event.preventDefault()
            this.close(true)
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

      // A selected item dismisses the panel; the link or handler does the rest.
      onSelect: function (event) {
        var item = event.target.closest ? event.target.closest('[role="menuitem"]') : null

        if (item) {
          this.close(false)
        }
      },

      close: function (returnFocus) {
        if (!this.open) {
          return
        }

        this.open = false
        this.unlisten()

        var panel = this.$refs.panel

        if (panel) {
          if (typeof panel.hidePopover === 'function') {
            try {
              panel.hidePopover()
            } catch (error) {
              // The popover was already dismissed by the browser.
            }
          }

          panel.classList.add('hidden')
        }

        if (returnFocus && this.$refs.area) {
          this.$refs.area.focus()
        }
      },

      closeOnOutside: function (event) {
        var panel = this.$refs.panel
        var area = this.$refs.area

        if (panel && panel.contains(event.target)) {
          return
        }

        if (area && area.contains(event.target)) {
          return
        }

        this.close(false)
      },

      closeOnScroll: function () {
        this.close(false)
      },

      listen: function () {
        document.addEventListener('click', this.onOutside)
        document.addEventListener('scroll', this.onScroll, true)
        document.addEventListener('keydown', this.onKey)
      },

      unlisten: function () {
        document.removeEventListener('click', this.onOutside)
        document.removeEventListener('scroll', this.onScroll, true)
        document.removeEventListener('keydown', this.onKey)
      },

      destroy: function () {
        this.close(false)
      },
    }
  })
})()
