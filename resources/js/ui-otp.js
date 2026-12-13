// Laravel UI one-time-code widget.
//
// One input holds the whole code, so this widget only sanitizes what the field
// already accepts from typing, paste and autofill. Completion is dispatched as
// an event; submission is optional. It registers through the shared runtime
// (ui.js), imports nothing and never starts Alpine.
(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiOtp', function (config) {
    config = config || {}

    var length = typeof config.length === 'number' && config.length > 0 ? config.length : 6
    var mode = config.mode || 'numeric'
    var submit = !!config.submit

    // Characters the mode allows; everything else is stripped by sanitize().
    var rejected = {
      numeric: /[^0-9]/g,
      alpha: /[^a-z]/gi,
      alphanumeric: /[^a-z0-9]/gi,
    }

    var strip = rejected[mode] || rejected.numeric

    return {
      value: '',
      completed: '',
      syncing: false,

      init: function () {
        this.value = this.$el.value || ''
        this.sync()
      },

      sanitize: function () {
        return String(this.value || '').replace(strip, '').slice(0, length)
      },

      isComplete: function () {
        return this.sanitize().length === length
      },

      sync: function () {
        var clean = this.sanitize()

        this.value = clean

        if (this.$el.value !== clean) {
          this.$el.value = clean
        }

        if (clean.length < length) {
          this.completed = ''

          return
        }

        // Once per completed value: editing back must not re-fire it.
        if (this.completed !== clean) {
          this.completed = clean
          this.$dispatch('ui-otp-complete', { value: clean })

          if (submit && this.$el.form) {
            this.$el.form.requestSubmit()
          }
        }
      },

      onInput: function () {
        if (this.syncing) {
          return
        }

        this.value = this.$el.value
        this.sync()

        // Livewire listens for input events; hand it the sanitized value once.
        this.syncing = true
        this.$el.dispatchEvent(new Event('input', { bubbles: true }))
        this.syncing = false
      },
    }
  })
})()
