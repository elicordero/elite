// Laravel UI sidebar widget.
//
// The sidebar is a layout region: this widget owns only the collapsed state and
// the toggle. It never traps focus, never locks scrolling and never persists the
// state — persistence is the host's choice, so nothing is written here.
//
// It registers through the shared runtime (ui.js), imports nothing and never
// starts Alpine.
(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiSidebar', function (config) {
    config = config || {}

    var mode = config.collapsible || null
    var breakpoint = typeof config.breakpoint === 'number' ? config.breakpoint : 1024
    var query = null

    return {
      collapsed: false,

      init: function () {
        if (mode !== 'mobile' || !window.matchMedia) {
          return
        }

        query = window.matchMedia('(max-width: ' + (breakpoint - 1) + 'px)')
        this.collapsed = query.matches
        this.onChange = function (event) {
          this.collapsed = event.matches
        }.bind(this)

        query.addEventListener('change', this.onChange)
      },

      toggle: function () {
        this.collapsed = !this.collapsed
      },

      destroy: function () {
        if (query && this.onChange) {
          query.removeEventListener('change', this.onChange)
        }
      },
    }
  })
})()
