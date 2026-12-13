// Laravel UI calendar widget.
//
// The month grid is rendered by Blade; this widget only moves focus between
// the rendered day buttons and asks the host to render another month. Arrows
// move within the grid, Home/End within the week, PageUp/PageDown change the
// month and Enter selects. Selection and month changes are dispatched as
// events, never computed into the markup.
//
// It registers through the shared runtime (ui.js), imports nothing and never
// starts Alpine.
(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiCalendar', function (config) {
    config = config || {}

    // ISO 1 (Monday) through 7 (Sunday).
    var startDay = typeof config.startDay === 'number' ? config.startDay : 1

    return {
      month: config.month || null,
      startDay: startDay,

      days: function () {
        return Array.prototype.slice.call(this.$el.querySelectorAll('[data-date]'))
      },

      // Outside days are empty cells, so the column comes from the date itself.
      column: function (day) {
        var parts = day.getAttribute('data-date').split('-')
        var date = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]))

        return (date.getDay() - (this.startDay % 7) + 7) % 7
      },

      available: function (day) {
        return day.getAttribute('aria-disabled') !== 'true'
      },

      // One tab stop at a time, wherever focus currently is.
      focusDay: function (day) {
        if (!day) {
          return
        }

        this.days().forEach(function (other) {
          other.setAttribute('tabindex', '-1')
        })

        day.setAttribute('tabindex', '0')
        day.focus()
      },

      move: function (day, offset) {
        var days = this.days()
        var index = days.indexOf(day)

        if (index < 0) {
          return
        }

        this.focusDay(days[index + offset])
      },

      home: function (day) {
        this.move(day, -this.column(day))
      },

      end: function (day) {
        this.move(day, 6 - this.column(day))
      },

      shiftMonth: function (offset) {
        if (!this.month) {
          return
        }

        var parts = this.month.split('-')
        var date = new Date(Number(parts[0]), Number(parts[1]) - 1 + offset, 1)
        var month = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0')

        this.month = month
        this.$dispatch('ui-calendar-month', { month: month })
      },

      previousMonth: function () {
        this.shiftMonth(-1)
      },

      nextMonth: function () {
        this.shiftMonth(1)
      },

      select: function (day) {
        if (!day || !this.available(day)) {
          return
        }

        var date = day.getAttribute('data-date')

        if (date) {
          this.$dispatch('ui-calendar-select', { date: date })
        }
      },

      dayFrom: function (event) {
        return event.target.closest ? event.target.closest('[data-date]') : null
      },

      onClick: function (event) {
        this.select(this.dayFrom(event))
      },

      onKeydown: function (event) {
        var day = this.dayFrom(event)

        if (!day) {
          return
        }

        switch (event.key) {
          case 'ArrowRight':
            event.preventDefault()

            if (this.column(day) < 6) {
              this.move(day, 1)
            }

            break
          case 'ArrowLeft':
            event.preventDefault()

            if (this.column(day) > 0) {
              this.move(day, -1)
            }

            break
          case 'ArrowDown':
            event.preventDefault()
            this.move(day, 7)
            break
          case 'ArrowUp':
            event.preventDefault()
            this.move(day, -7)
            break
          case 'Home':
            event.preventDefault()
            this.home(day)
            break
          case 'End':
            event.preventDefault()
            this.end(day)
            break
          case 'PageUp':
            event.preventDefault()
            this.previousMonth()
            break
          case 'PageDown':
            event.preventDefault()
            this.nextMonth()
            break
          case 'Enter':
          case ' ':
            event.preventDefault()
            this.select(day)
            break
        }
      },
    }
  })
})()
