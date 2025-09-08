const templateRequest = async (url) => {
	const response = await fetch(url);
	const text = await response.text();

	const parser = new DOMParser();
	const html = parser.parseFromString(text, "text/html");
	const content = html.body.innerHTML;

	return { html, content };
};

const seoChecklist = [
	{
		rule: "This page has a title and is (under 60 characters)",
		validationMethod: () => (document.querySelector("title").innerText ? true : false),
	},
	{
		rule: "The page has a meta description (120 - 160 characters)",
		validationMethod: () => (document.querySelector("meta[name='description']").innerHTML ? true : false),
	},
	{
		rule: "The page has an h1 heading tag",
		validationMethod: () => ([...document.querySelectorAll("h1")].length === 1 ? true : false),
	},
	{
		rule: "Content on the page is at least 300+ words",
		validationMethod: () => ([...document.querySelectorAll("h1")].length === 1 ? true : false),
	},
];

export function toolbar() {
	return {
		seoChecklistMenuOpen: false,
		searchQuery: "",

		focusSearch() {
			document.querySelector("#cat-search").focus();
		},

		init() {
			this.getSeoChecklist();
			this.renderSearchResults();
		},

		getSeoChecklist() {
			const test = seoChecklist.map(({ rule, validationMethod }) => {
				return {
					rule,
					passed: validationMethod(),
				};
			});
		},

		async renderSearchResults() {
			const { html, content } = await templateRequest(`/author-toolbar/search?query=${this.searchQuery}`);

			document.querySelector("#cat-search-results").outerHTML = content;
		},
	};
}
