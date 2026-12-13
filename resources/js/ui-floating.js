// Anchored surfaces: tooltip and popover.
//
// Both widgets register through window.Ui so the core runtime owns the Alpine
// handoff. Document listeners exist only while a surface is visible and are
// removed in hide()/close(), which destroy() also runs on morph.
(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiTooltip', function (config) {
    var options = config || {}
    var delay = typeof options.delay === 'number' ? options.delay : 300

    return {
      open: false,
      timer: null,
      onEscape: null,

      init: function () {
        var self = this

        // Escape hides the tooltip and nothing else: focus is never moved.
        this.onEscape = function (event) {
          if (event.key === 'Escape') {
            self.hide()
          }
        }
      },

      show: function () {
        this.clearTimer()

        var self = this

        this.timer = setTimeout(function () {
          self.timer = null
          self.open = true
          document.addEventListener('keydown', self.onEscape)
        }, delay)
      },

      hide: function () {
        this.clearTimer()
        document.removeEventListener('keydown', this.onEscape)
        this.open = false
      },

      clearTimer: function () {
        if (this.timer !== null) {
          clearTimeout(this.timer)
          this.timer = null
        }
      },

      destroy: function () {
        this.hide()
      },
    }
  })

  window.Ui.register('uiPopover', function (config) {
    var options = config || {}
    var dismissible = options.dismissible !== false

    return {
      open: false,
      panelId: options.panelId || null,
      listener: null,

      init: function () {
        var self = this
        var root = this.$el

        this.listener = function (event) {
          if (event.key === 'Escape') {
            self.close()

            return
          }

          if (event.type === 'click' && dismissible && !root.contains(event.target)) {
            self.close()
          }
        }
      },

      toggle: function () {
        if (this.open) {
          this.close()

          return
        }

        this.open = true
        document.addEventListener('keydown', this.listener)
        document.addEventListener('click', this.listener)
      },

      close: function () {
        this.open = false
        document.removeEventListener('keydown', this.listener)
        document.removeEventListener('click', this.listener)
      },

      destroy: function () {
        this.close()
      },
    }
  })
})()
