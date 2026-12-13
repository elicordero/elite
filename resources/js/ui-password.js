// Password visibility toggle.
//
// Registered like every other widget: the runtime hands it to Alpine once.
// It only flips the input's `type`, so the bound value and Livewire's model
// binding are untouched.
(function () {
  if (!window.Ui) {
    return
  }

  window.Ui.register('uiPassword', function () {
    return {
      shown: false,

      toggle: function () {
        this.shown = !this.shown
      },
    }
  })
})()
