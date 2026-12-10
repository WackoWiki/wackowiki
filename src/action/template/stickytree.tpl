[ === main === ]
	[ ' help ' ]
	<nav id="ww-sticky-tree" class="ww-sticky-rail ww-sticky-tree[ ' empty ' ]" aria-label="[ ' heading | e attr ' ]">
		<p class="ww-sticky-rail__title">[ ' heading | e ' ]</p>
		<ul class="ww-sticky-tree__list">
			[= a _ =
				<li class="ww-sticky-tree__ancestor" data-level="0">
					<a href="[ ' href ' ]" title="[ ' tag | e attr ' ]">[ ' text | e ' ]</a>
				</li>
			=]
			[= p _ =
				<li class="ww-sticky-tree__parent" data-level="0">
					<a href="[ ' href ' ]" title="[ ' tag | e attr ' ]">↑ [ ' text | e ' ]</a>
				</li>
			=]
			[= s _ =
				<li class="[ ' class ' ]" data-level="1">
					[= cur _ =
						<span class="ww-sticky-tree__current" title="[ ' tag | e attr ' ]">[ ' text | e ' ]</span>
					=]
					[= link _ =
						<a href="[ ' href ' ]" title="[ ' tag | e attr ' ]">[ ' text | e ' ]</a>
					=]
					[= c _ =
						<ul>
							<li data-level="2">
								<a href="[ ' href ' ]" title="[ ' tag | e attr ' ]">[ ' text | e ' ]</a>
							</li>
						</ul>
					=]
				</li>
			=]
			[= co _ =
				<li data-level="2">
					<a href="[ ' href ' ]" title="[ ' tag | e attr ' ]">[ ' text | e ' ]</a>
				</li>
			=]
		</ul>
	</nav>