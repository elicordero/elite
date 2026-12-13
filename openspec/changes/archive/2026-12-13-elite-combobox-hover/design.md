# Design

## Context

See proposal.md. Options carry `aria-selected` for the active one and a class bound to that state; there is no pointer affordance.

## Decisions

### D1 — Hover reuses the active pair

`hover:bg-ui-accent hover:text-ui-accent-foreground` on the option class, the same pair `option-active` uses.

- **Why:** one highlight, two inputs. A different hover colour would imply a different meaning.
- **Consequence:** a hovered but not active option looks active; pressing Enter still selects the active one, which is the documented keyboard contract.

### D2 — Pointer movement does not take over the active option

Hover changes appearance only.

- **Why:** moving the mouse across the list while typing would otherwise move the active option and change what Enter selects — surprising in a filtered list.
- **Consequence:** the keyboard owner stays the keyboard; the docs say so.

## Risks / Trade-offs

- **A hovered option that Enter will not select** → same colour is the price of not stealing the active state; acceptable and matches the pattern in most comboboxes that keep an explicit active descendant.
