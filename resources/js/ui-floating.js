// Anchored surfaces: tooltip and popover.
//
// Both widgets register through window.Ui so the core runtime owns the Alpine
// handoff. Document listeners exist only while a surface is visible and are
// removed in hide()/close(), which destroy() also runs on morph.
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

  function directionClass(position, phase) {
    var pair = motion[position] || motion.bottom

    return phase === 'leave' ? pair[1] : pair[0]
  }

  window.Ui.register('uiTooltip', function (config) {
    var options = config || {}
    var delay = typeof options.delay === 'number' ? options.delay : 300

    return {
      open: false,
      timer: null,
      onEscape: null,
      position: options.position || 'top',

      directionClass: function (phase) {
        return directionClass(this.position, phase)
      },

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
      position: options.position || 'bottom',
      listener: null,

      directionClass: function (phase) {
        return directionClass(this.position, phase)
      },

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
