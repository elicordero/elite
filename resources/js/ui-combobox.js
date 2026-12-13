// Laravel UI combobox widget.
//
// One registration serves both the combobox and the command palette: filter a
// rendered list, keep DOM focus in the input, and mark the active option with
// aria-activedescendant. Filtering is client-side over the rendered options;
// this file never issues a request.
//
// It registers through the shared runtime (ui.js) so Alpine receives it during
// "livewire:init". This file never starts Alpine and imports nothing.
(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiCombobox', function (config) {
    config = config || {}

    return {
      open: config.open === true,
      query: '',
      active: null,
      activeIndex: -1,
      value: config.value || null,
      label: config.label || '',
      listboxId: config.listboxId || null,
      activate: config.activate === true,

      init: function () {
        this.onOutside = this.closeOnOutside.bind(this)

        if (this.open) {
          this.listen()
        }
      },

      // Every rendered option, hidden or not. The list keeps them in the DOM.
      options: function () {
        if (!this.$refs.list) {
          return []
        }

        return Array.prototype.slice.call(this.$refs.list.querySelectorAll('[role="option"]'))
      },

      // Options that can take the active state: visible and not disabled.
      selectable: function () {
        return this.options().filter(function (option) {
          return !option.hidden && option.getAttribute('aria-disabled') !== 'true'
        })
      },

      openList: function () {
        if (this.open) {
          return
        }

        this.open = true
        this.query = ''

        if (this.$refs.input) {
          this.$refs.input.value = ''
        }

        this.filter()
        this.listen()
      },

      toggle: function () {
        if (this.open) {
          this.close()
        } else {
          this.openList()
        }
      },

      // Case-insensitive over label and keywords; an empty query matches all.
      matches: function (option) {
        var query = this.query.trim().toLowerCase()

        if (query === '') {
          return true
        }

        var label = (option.getAttribute('data-label') || option.textContent || '').toLowerCase()
        var keywords = (option.getAttribute('data-keywords') || '').toLowerCase()

        return label.indexOf(query) !== -1 || keywords.indexOf(query) !== -1
      },

      // Narrows the rendered options and resets the active option to the first
      // enabled match. Disabled matches stay visible but never become active.
      filter: function () {
        var self = this

        this.options().forEach(function (option) {
          option.hidden = !self.matches(option)
        })

        var enabled = this.selectable()

        this.active = enabled.length ? enabled[0].id : null
        this.activeIndex = enabled.length ? 0 : -1
      },

      next: function () {
        var options = this.selectable()

        if (!options.length) {
          return
        }

        var index = this.indexOfActive(options)

        this.setActive(options[(index + 1) % options.length], (index + 1) % options.length)
      },

      prev: function () {
        var options = this.selectable()

        if (!options.length) {
          return
        }

        var index = this.indexOfActive(options)

        this.setActive(options[index <= 0 ? options.length - 1 : index - 1], index <= 0 ? options.length - 1 : index - 1)
      },

      indexOfActive: function (options) {
        for (var index = 0; index < options.length; index += 1) {
          if (options[index].id === this.active) {
            return index
          }
        }

        return -1
      },

      setActive: function (option, index) {
        this.active = option.id
        this.activeIndex = index
      },

      // Enter activates the active option; links and buttons run themselves.
      selectActive: function () {
        var active = this.active
        var option = this.options().filter(function (candidate) {
          return candidate.id === active
        })[0]

        if (!option || option.getAttribute('aria-disabled') === 'true') {
          return
        }

        this.choose(option, true)
      },

      // Pointer selection: the click already happened, so no second click.
      select: function (event) {
        var option = event.target.closest ? event.target.closest('[role="option"]') : null

        if (!option || !this.$refs.list || !this.$refs.list.contains(option)) {
          return
        }

        if (option.getAttribute('aria-disabled') === 'true') {
          event.preventDefault()

          return
        }

        this.choose(option, false)
      },

      // Writes the value, shows the label, reports the selection and closes.
      choose: function (option, activate) {
        this.value = option.getAttribute('data-value')
        this.label = option.getAttribute('data-label') || (option.textContent || '').trim()

        if (this.$refs.value) {
          this.$refs.value.value = this.value
          this.$refs.value.dispatchEvent(new Event('input', { bubbles: true }))
          this.$refs.value.dispatchEvent(new Event('change', { bubbles: true }))
        }

        this.close()
        this.$dispatch('ui-combobox-select', { value: this.value, label: this.label })

        if (activate && this.activate) {
          option.click()
        }
      },

      close: function () {
        if (!this.open) {
          return
        }

        this.open = false
        this.query = ''
        this.active = null
        this.activeIndex = -1
        this.unlisten()

        if (this.$refs.input) {
          this.$refs.input.value = this.label
        }
      },

      onKeydown: function (event) {
        switch (event.key) {
          case 'ArrowDown':
            event.preventDefault()

            if (this.open) {
              this.next()
            } else {
              this.openList()
            }

            break
          case 'ArrowUp':
            event.preventDefault()

            if (this.open) {
              this.prev()
            } else {
              this.openList()
            }

            break
          case 'Enter':
            if (!this.open) {
              return
            }

            event.preventDefault()
            this.selectActive()
            break
          case 'Escape':
            if (!this.open) {
              return
            }

            event.preventDefault()
            this.close()
            break
          case 'Tab':
            // Close without trapping focus; the browser moves it as usual.
            this.close()
            break
        }
      },

      closeOnOutside: function (event) {
        if (this.$el.contains(event.target)) {
          return
        }

        this.close()
      },

      listen: function () {
        document.addEventListener('click', this.onOutside)
      },

      unlisten: function () {
        document.removeEventListener('click', this.onOutside)
      },

      destroy: function () {
        this.unlisten()
      },
    }
  })
})()
