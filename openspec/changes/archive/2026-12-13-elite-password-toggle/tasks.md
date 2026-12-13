# Tasks

- [x] 1.1 Add a `viewable` prop to `eli:input`, gated on `type="password"`, and a `uiPassword` widget that flips the input type; verify tests cover reveal, value preservation, and that no request is involved.
- [x] 1.2 Render the toggle as a non-submitting button with a static `aria-pressed`, a live binding and a translated label; add the two keys to the English and Spanish files and verify both locales resolve.
- [x] 1.3 Place the toggle in the control row for composed fields and absolutely for bare inputs, ahead of any trailing icon; verify no overlap with the trailing slot or the loading ring.
- [x] 1.4 Document `viewable` in the README and the agent skill's forms reference; verify the documentation test compiles.
- [x] 1.5 Run the full gate on both Laravel matrix legs; verify exit 0 with no skipped tests.
