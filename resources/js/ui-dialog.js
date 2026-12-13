// Dialog widget: state only. The browser owns the modal contract — focus
// trapping, inert background, Escape ordering and focus return.
(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiDialog', function (config) {
    config = config || {}

    return {
      open: false,
      name: config.name,
      locked: false,

      init: function () {
        this.onOpenEvent = function (event) {
          if (event.detail && event.detail.name === this.name) {
            this.show()
          }
        }.bind(this)

        this.onCloseEvent = function (event) {
          if (event.detail && event.detail.name === this.name) {
            this.hide()
          }
        }.bind(this)

        document.addEventListener('ui-dialog-open', this.onOpenEvent)
        document.addEventListener('ui-dialog-close', this.onCloseEvent)
      },

      show: function () {
        if (this.open) {
          return
        }

        this.open = true

        if (!this.$refs.dialog.open) {
          this.$refs.dialog.showModal()
        }

        window.Ui.lockScroll()
        this.locked = true

        var first = this.$refs.dialog.querySelector(
          'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        )

        if (first) {
          first.focus()
        }
      },

      hide: function () {
        if (this.$refs.dialog.open) {
          this.$refs.dialog.close()
          return
        }

        this.onClose()
      },

      onCancel: function (event) {
        if (config.escapable === false) {
          event.preventDefault()
        }
      },

      onClickBackdrop: function (event) {
        if (event.target === this.$refs.dialog && config.dismissible !== false) {
          this.hide()
        }
      },

      onClose: function () {
        this.open = false

        if (this.locked) {
          window.Ui.unlockScroll()
          this.locked = false
        }
      },

      destroy: function () {
        document.removeEventListener('ui-dialog-open', this.onOpenEvent)
        document.removeEventListener('ui-dialog-close', this.onCloseEvent)

        if (this.locked) {
          window.Ui.unlockScroll()
          this.locked = false
        }
      },
    }
  })
})()
