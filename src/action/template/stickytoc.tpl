[ === main === ]
	[ ' help ' ]
	[= toggle _ =
		<button type="button" id="ww-sticky-toc-toggle" class="ww-sticky-toc-toggle" aria-controls="ww-sticky-toc" aria-expanded="false" title="[ ' title | e attr ' ]">☰</button>
	=]
	<nav id="ww-sticky-toc" class="ww-sticky-rail ww-sticky-toc[ ' empty ' ]" aria-label="[ ' heading | e attr ' ]">
		<p class="ww-sticky-rail__title ww-sticky-toc__title">[ ' heading | e ' ]</p>
		<ul id="ww-sticky-toc-list" class="ww-sticky-toc__list" data-comments-label="[ ' comments | e attr ' ]">
[= toc _ =
			<li class="ww-sticky-toc__item" data-level="[ ' level ' ]"><a href="[ ' href ' ]">[ ' text | e ' ]</a></li>
=]
		</ul>
	</nav>
