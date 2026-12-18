/*
 * Simple accordion for <div class="accordion-item closed"><h3>…</h3>…</div> markup.
 * Clicking a heading opens its item and closes the others; clicking an open
 * heading closes it.
 *
 * Previously this re-attached click handlers to every <h3> on the page every
 * 5 seconds (so they piled up) and replaced window.onload. Now one delegated
 * listener handles all items, including ones added to the page later.
 */
class AccordionModule {
	constructor() {
		document.addEventListener("click", function (event) {
			var heading = event.target.closest(".accordion-item > h3")
			if (!heading) return

			var item = heading.parentNode
			var wasClosed = item.classList.contains("closed")

			var items = document.querySelectorAll(".accordion-item")
			for (var i = 0; i < items.length; i++) {
				items[i].classList.remove("open")
				items[i].classList.add("closed")
			}

			if (wasClosed) {
				item.classList.remove("closed")
				item.classList.add("open")
			}
		})
	}
}
export default AccordionModule
