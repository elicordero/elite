// Laravel UI client runtime.
//
// Plain script: no build step, no dependencies, and nothing loaded from Alpine
// or Livewire. Livewire owns its single Alpine instance; this file only hooks
// the event it emits so widget registrations can be added additively.
//
// Widget files call Ui.register() while they load; the registrations are handed
// to Alpine during "livewire:init", which fires after Alpine is available and
// before Alpine boots. Without Livewire the event never fires and every
// component degrades to its static markup.
(function () {
  if (window.__laravelUiBooted) {
    return
  }

  window.__laravelUiBooted = true

  var locks = 0

  var Ui = {
    widgets: {},

    // Widgets register themselves here; core hands them to Alpine once.
    register: function (name, factory) {
      Ui.widgets[name] = factory
    },

    prefersReducedMotion: function () {
      return window.matchMedia('(prefers-reduced-motion: reduce)').matches
    },

    // Nested modals must not unlock the page early, so the lock is counted.
    lockScroll: function () {
      locks += 1
      document.documentElement.classList.add('ui-scroll-locked')
    },

    unlockScroll: function () {
      locks = Math.max(0, locks - 1)

      if (locks === 0) {
        document.documentElement.classList.remove('ui-scroll-locked')
      }
    },

    // A stable id per instance, so aria-controls can point somewhere real.
    id: function (prefix) {
      return prefix + '-' + Math.random().toString(36).slice(2, 10)
    },
  }

  window.Ui = Ui

  document.addEventListener('livewire:init', function () {
    if (!window.Alpine) {
      return
    }

    Object.keys(Ui.widgets).forEach(function (name) {
      window.Alpine.data(name, Ui.widgets[name])
    })
  })
})()
