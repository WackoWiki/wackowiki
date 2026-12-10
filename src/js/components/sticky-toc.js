/**
 * WackoWiki Sticky Table of Contents
 *
 * - Enhances the table of contents that the server has drawn: it adds the
 *   headings of the comments and the active state of the section that the
 *   visitor reads.
 * - Highlights the active section via Intersection Observer.
 * - Optionally limits visible items around the active entry
 *   for very long documents.
 * - Opens the drawer of the table on a small screen: the button that the
 *   server has drawn shows the table at the bottom of the screen.
 *
 * The panel itself is drawn by the server: the browser never moves it, a
 * visitor without a script reads the table as it is.
 *
 * Does NOT replace {{toc}}; it is an independent navigation aid.
 */
(function () {
	'use strict';

	const CONFIG = {
		/** Max items shown above/below active (0 = show all) */
		neighbourLimit: 5,
		/** IntersectionObserver threshold */
		threshold: 0.15,
		/** Root margin – prefer upper portion of viewport */
		rootMargin: '-10% 0px -55% 0px',
		/**
		 * Page-body headings only (class=heading + id).
		 * Comment *section* headings are collected separately so we can
		 * interleave each comment's title first.
		 */
		pageHeadingSelector:
			'#page-show h2.heading[id], #page-show h3.heading[id], #page-show h4.heading[id], ' +
			'#page-show h5.heading[id], #page-show h6.heading[id]',
		/**
		 * Headings inside a comment body (not the comment title itself).
		 */
		commentBodyHeadingSelector:
			'.comment-text section h2.heading[id], .comment-text section h3.heading[id], ' +
			'.comment-text section h4.heading[id], ' +
			'.comment-body h2.heading[id], .comment-body h3.heading[id], .comment-body h4.heading[id]',
		/**
		 * Comment title headers – one entry per comment, gets the 💬 marker.
		 * Anchor target is the parent <li id="CommentN">.
		 */
		commentTitleSelector:
			'li.comment > article.comment-text > header.comment-title h2, ' +
			'li.comment header.comment-title h2, ' +
			'#header-comments li.comment .comment-title h2',
		/** Sidebar root */
		tocRoot: '#ww-sticky-toc',
		/** List inside sidebar */
		tocList: '#ww-sticky-toc-list',
		/** The button that opens the table on a small screen */
		tocToggle: '#ww-sticky-toc-toggle',
		/** Min headings before sidebar is shown */
		minHeadings: 2,
		/** Include the headings of the comments in the table */
		includeComments: true,
	};

	function qs(sel, ctx) {
		return (ctx || document).querySelector(sel);
	}

	function qsa(sel, ctx) {
		return Array.from((ctx || document).querySelectorAll(sel));
	}

	/**
	 * Extract visible heading text, stripping navigation-only anchors
	 * (.self-link, .edit-section) that are not part of the title.
	 */
	function headingText(el) {
		const clone = el.cloneNode(true);
		qsa('a.self-link, a.edit-section', clone).forEach((a) => a.remove());
		// Also drop any leftover empty anchors / pure whitespace nodes noise
		return (clone.textContent || '').replace(/\s+/g, ' ').trim();
	}

	/**
	 * The name of the anchor that a link of the table points to.
	 */
	function anchorId(link) {
		const href = link.getAttribute('href') || '';
		const hash = href.indexOf('#');

		return hash === -1 ? '' : decodeURIComponent(href.slice(hash + 1));
	}

	/**
	 * Collect headings from page body and comments (in document order).
	 *
	 * Returns [{ key, id, text, level, isCommentTitle, el }, ...]
	 * - key            → unique per ToC row (never shared, even if HTML ids collide)
	 * - id             → DOM id used for href / deep links
	 * - isCommentTitle → comment H2 title (only these get 💬)
	 *
	 * If the formatter reuses the parent page_id for comment headings,
	 * multiple nodes can share the same HTML id. We still list both rows
	 * but activate only one via `key`, never by matching title text.
	 */
	/**
	 * True when the node lives inside a comment block (not the page body).
	 * Comments are often nested under #page-show, so the page selector alone
	 * would otherwise pick them up and list them twice.
	 */
	function isInsideComment(el) {
		return !!(
			el.closest('li.comment') ||
			el.closest('#header-comments') ||
			el.closest('.comment-text') ||
			el.closest('.comment-body') ||
			el.closest('[id^="Comment"]')
		);
	}

	function collectHeadings() {
		const entries = [];
		let seq = 0;
		const seen = new WeakSet(); // each heading element at most once

		const push = (partial) => {
			if (!partial.el || seen.has(partial.el)) {
				return;
			}
			seen.add(partial.el);
			entries.push({
				key: 'toc-' + seq++,
				...partial,
			});
		};

		// 1) Page body headings only – skip anything inside a comment
		qsa(CONFIG.pageHeadingSelector).forEach((el) => {
			if (isInsideComment(el)) {
				return;
			}
			const text = headingText(el);
			if (!el.id || !text) {
				return;
			}
			push({
				id: el.id,
				text,
				level: parseInt(el.tagName.charAt(1), 10) || 2,
				isCommentTitle: false,
				el,
			});
		});

		// 2) Comments: title first, then body headings under that comment
		if (CONFIG.includeComments) {
			const commentItems = qsa(
				'#header-comments li.comment[id], li.comment[id^="Comment"]'
			);

			if (commentItems.length) {
				commentItems.forEach((li) => {
					const titleEl = qs('header.comment-title h2, .comment-title h2', li);
					const commentId = li.id; // e.g. Comment621

					if (titleEl && commentId) {
						const text = headingText(titleEl);
						if (text) {
							push({
								id: commentId,
								text,
								level: 2,
								isCommentTitle: true,
								el: titleEl,
							});
						}
					}

					qsa(CONFIG.commentBodyHeadingSelector, li).forEach((el) => {
						const text = headingText(el);
						if (!el.id || !text) {
							return;
						}
						push({
							id: el.id,
							text,
							level: parseInt(el.tagName.charAt(1), 10) || 2,
							isCommentTitle: false,
							el,
						});
					});
				});
			} else {
				qsa(CONFIG.commentBodyHeadingSelector).forEach((el) => {
					const text = headingText(el);
					if (!el.id || !text) {
						return;
					}
					push({
						id: el.id,
						text,
						level: parseInt(el.tagName.charAt(1), 10) || 2,
						isCommentTitle: false,
						el,
					});
				});
			}
		}

		return entries;
	}

	/**
	 * The table of the server is the base of the list of the browser: the
	 * entries that the server knows keep their place, the entries that the
	 * server does not know (the headings of the comments) are added, the
	 * entries that the body of the page does not have any more are gone.
	 */
	function reconcileList(headings, listEl) {
		const serverItems = qsa('.ww-sticky-toc__item', listEl);
		const known = new Map();

		serverItems.forEach((li) => {
			const link = qs('a', li);
			const id = link ? anchorId(link) : '';

			if (id) {
				known.set(id, li);
			}
		});

		const ordered = [];
		const used = new Set();

		headings.forEach((h) => {
			const li = known.get(h.id);

			if (li) {
				used.add(li);
				ordered.push({ li, heading: h });
			} else {
				ordered.push({ li: document.createElement('li'), heading: h });
			}
		});

		// the entries that the body of the page does not have any more are gone
		serverItems.forEach((li) => {
			if (!used.has(li)) {
				li.remove();
			}
		});

		// the label of the comments is placed again
		const oldLabel = qs('.ww-sticky-toc__group-label', listEl);
		if (oldLabel) {
			oldLabel.remove();
		}

		let labelAdded = false;

		ordered.forEach((entry, index) => {
			const h = entry.heading;
			const li = entry.li;

			li.className = 'ww-sticky-toc__item' + (h.isCommentTitle ? ' is-comment' : '');
			li.dataset.level = String(h.level);
			li.dataset.index = String(index);
			li.dataset.tocKey = h.key;

			let link = qs('a', li);
			if (!link) {
				link = document.createElement('a');
				li.appendChild(link);
			}
			link.href = '#' + h.id;
			link.textContent = h.text;
			link.title = h.text;
			link.dataset.targetId = h.id;
			link.dataset.tocKey = h.key;

			if (h.isCommentTitle && !labelAdded) {
				labelAdded = true;

				const label = document.createElement('li');
				label.className = 'ww-sticky-toc__group-label';
				label.textContent = listEl.dataset.commentsLabel || 'Comments';
				label.setAttribute('role', 'presentation');
				listEl.appendChild(label);
			}

			listEl.appendChild(li);
		});
	}

	/**
	 * Limit visible items: show active ± neighbourLimit, dim or hide the rest.
	 */
	function applyVisibilityLimit(listEl, activeIndex) {
		const limit = CONFIG.neighbourLimit;
		if (!limit || limit < 1) {
			// show all
			qsa('.ww-sticky-toc__item', listEl).forEach((li) => {
				li.classList.remove('is-hidden', 'is-dimmed');
			});
			return;
		}

		const items = qsa('.ww-sticky-toc__item', listEl);
		const total = items.length;
		if (total <= limit * 2 + 1) {
			items.forEach((li) => li.classList.remove('is-hidden', 'is-dimmed'));
			return;
		}

		const lo = Math.max(0, activeIndex - limit);
		const hi = Math.min(total - 1, activeIndex + limit);

		items.forEach((li, i) => {
			li.classList.remove('is-hidden', 'is-dimmed');
			if (i < lo || i > hi) {
				// Far away → hide; near edge of window → dim
				if (i < lo - 2 || i > hi + 2) {
					li.classList.add('is-hidden');
				} else {
					li.classList.add('is-dimmed');
				}
			}
		});
	}

	/**
	 * Scroll only the sticky sidebar panel so `el` is visible.
	 * Must NOT use element.scrollIntoView() – browsers treat that as a
	 * document scroll and jump the page (breaks #CommentN deep links).
	 */
	function scrollSidebarTo(el) {
		const panel = el && el.closest(CONFIG.tocRoot);
		if (!panel || !el) {
			return;
		}
		const panelRect = panel.getBoundingClientRect();
		const elRect = el.getBoundingClientRect();
		const offset = elRect.top - panelRect.top + panel.scrollTop;
		const target =
			offset - panel.clientHeight / 2 + elRect.height / 2;
		panel.scrollTop = Math.max(0, target);
	}

	/**
	 * Set active link by unique ToC key (not by title text, not by HTML id alone).
	 * HTML ids can collide when page and comment headings share a page_id prefix.
	 */
	function setActive(listEl, key) {
		if (!key) {
			return;
		}
		const links = qsa('a[data-toc-key]', listEl);
		let activeIndex = -1;

		links.forEach((a) => {
			const on = a.dataset.tocKey === key;
			a.classList.toggle('is-active', on);
			if (on) {
				activeIndex = parseInt(a.parentElement.dataset.index, 10);
				scrollSidebarTo(a);
			}
		});

		if (activeIndex >= 0) {
			applyVisibilityLimit(listEl, activeIndex);
		}
	}

	/**
	 * Resolve initial active key from location.hash.
	 * If several entries share the same HTML id, prefer the first in document order
	 * (page body before comments) unless the hash target element is known.
	 */
	function keyFromHash(headings, hashId) {
		if (!hashId) {
			return headings[0] ? headings[0].key : null;
		}
		const target = document.getElementById(hashId);
		if (target) {
			const exact = headings.find((h) => h.el === target);
			if (exact) {
				return exact.key;
			}
			// Comment block: hash is CommentN; title entry uses that id
			const inComment = headings.find(
				(h) => h.id === hashId && (h.el === target || target.contains(h.el))
			);
			if (inComment) {
				return inComment.key;
			}
		}
		const first = headings.find((h) => h.id === hashId);
		return first ? first.key : headings[0].key;
	}

	/**
	 * Intersection Observer for active section tracking.
	 * Maps observed DOM nodes → unique ToC keys (not HTML ids), so two
	 * headings that share the same id string still highlight independently.
	 */
	function observeSections(headings, listEl) {
		if (!('IntersectionObserver' in window)) {
			return;
		}

		const keyByNode = new WeakMap();
		const visible = new Map(); // key → { entry, level }

		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					const key = keyByNode.get(entry.target);
					if (!key) {
						return;
					}
					if (entry.isIntersecting) {
						visible.set(key, {
							entry,
							level: parseInt(entry.target.tagName?.charAt(1), 10) || 2,
						});
					} else {
						visible.delete(key);
					}
				});

				if (visible.size === 0) {
					return;
				}

				// Prefer the top-most intersecting target; on a tie prefer
				// deeper headings so a comment body h2 wins over the title.
				let best = null;
				let bestTop = Infinity;
				let bestLevel = -1;
				visible.forEach((info, key) => {
					const top = info.entry.boundingClientRect.top;
					if (
						top < bestTop - 1 ||
						(Math.abs(top - bestTop) <= 1 && info.level > bestLevel)
					) {
						bestTop = top;
						bestLevel = info.level;
						best = key;
					}
				});

				if (best) {
					setActive(listEl, best);
				}
			},
			{
				root: null,
				rootMargin: CONFIG.rootMargin,
				threshold: CONFIG.threshold,
			}
		);

		headings.forEach((h) => {
			keyByNode.set(h.el, h.key);
			observer.observe(h.el);
		});
	}

	/**
	 * The drawer of the table of contents on a small screen: the button
	 * that the server has drawn opens the table at the bottom of the
	 * screen, the table closes itself when the visitor chooses a link.
	 *
	 * The button is not shown on a wide screen: the style of the theme
	 * hides it there.
	 */
	function bindMobileToggle(tocRoot, toggleBtn) {
		if (!toggleBtn || !tocRoot) {
			return;
		}

		const isSmallScreen = () =>
			window.getComputedStyle(toggleBtn).display !== 'none';

		toggleBtn.addEventListener('click', () => {
			const open = tocRoot.classList.toggle('is-open');
			toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});

		// the table closes itself when the visitor chooses a link
		tocRoot.addEventListener('click', (e) => {
			if (e.target.closest('a[data-target-id]') && isSmallScreen()) {
				tocRoot.classList.remove('is-open');
				toggleBtn.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/**
	 * Read optional config from data attributes on the body element (the
	 * settings of the wiki and of the visitor) and from the root element.
	 */
	function readConfig(root) {
		const body = document.body;
		const data = (body && body.dataset) || {};

		const n = parseInt(data.stickyTocNeighbours || (root && root.dataset.neighbourLimit), 10);
		if (!isNaN(n) && n >= 0) {
			CONFIG.neighbourLimit = n;
		}
		const min = parseInt(data.stickyTocMin || (root && root.dataset.minHeadings), 10);
		if (!isNaN(min) && min >= 1) {
			CONFIG.minHeadings = min;
		}
		const comments = parseInt(data.stickyTocComments || (root && root.dataset.includeComments), 10);
		if (!isNaN(comments)) {
			CONFIG.includeComments = comments === 1;
		}
	}

	function init() {
		const tocRoot = qs(CONFIG.tocRoot);
		const listEl = qs(CONFIG.tocList);
		const toggleBtn = qs(CONFIG.tocToggle);

		// the panel is drawn by the server: the browser does not create it
		if (!tocRoot || !listEl) {
			return;
		}

		readConfig(tocRoot);

		const headings = collectHeadings();

		if (headings.length < CONFIG.minHeadings) {
			// the table of the server is not shown either
			tocRoot.classList.add('is-empty');
			tocRoot.hidden = true;
			if (toggleBtn) {
				toggleBtn.hidden = true;
			}
			return;
		}

		tocRoot.classList.remove('is-empty');
		tocRoot.hidden = false;
		if (toggleBtn) {
			toggleBtn.hidden = false;
		}

		reconcileList(headings, listEl);
		observeSections(headings, listEl);
		bindMobileToggle(tocRoot, toggleBtn);

		// Initial active state by unique key (hash target or first entry)
		const hashId = location.hash
			? decodeURIComponent(location.hash.slice(1))
			: '';
		setActive(listEl, keyFromHash(headings, hashId));
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
