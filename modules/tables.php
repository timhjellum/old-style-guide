<div class="pattern-page pattern-page--forms pattern-page--gallery" data-page-script="pattern-examples" data-keep-eia-classes>
	<section class="example" id="tables">
		<h2 class="example__title">Basic Table</h2>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col"><code>left aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
							<td colSpan="4" scope="colgroup"> <code>left aligned</code> </td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Full Width</h2>
<!--   instructions -->
		<p> Adding a <code>&lt;full-width&gt;</code> to the table class ( &lt;table class="basic-table full-width&gt;). </p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col"><code>left aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
							<td colSpan="4" scope="colgroup"><code>left aligned</code> </td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Caption</h2>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<caption> Primary Caption Goes Here <br /> <span>(Secondary Caption if needed)</span> </caption>
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>...</td>
							<td>...</td>
							<td>...</td>
							<td>...</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">HEAD</h2>
		<p><code>&lt;head&gt;...&lt;/head&gt;</code></p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead class="double-header">
						<tr>
							<th scope="col"><code>left aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Double Head</h2>
<!--   instructions -->
		<p class="accessibility">ACCESSIBILITY REQUIREMENT<br> Add a <code>scope="colgroup"</code> whenever you use a <code>colspan="x"</code>. </p>

		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead class="double-header">
						<tr scope="colgroup">
							<th scope="col"></th>
							<th colSpan="2" scope="colgroup"><code>left aligned</code> </th>
							<th colSpan="2" scope="colgroup"><code>left aligned</code> </th>
						</tr>
						<tr>
							<th scope="col"><code>left aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<td scope="row"><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Row head</h2>
<!--   instructions -->
		<p> Adding a <code>class="sectionhead"</code> to the table row. </p>
		<p class="accessibility">ACCESSIBILITY REQUIREMENT<br> Add a <code>scope="colgroup"</code> whenever you use a <code>colspan="x"</code>. </p>

		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<td colSpan="4" scope="colgroup" class="sectionhead"> Aligned-left </td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr class="sectionhead">
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Table Rows</h2>
		<p><code> &lt;tbody&gt;... &lt;/tbody&gt;</code></p>
		<p><code>&lt;head&gt;...&lt;/head&gt;</code></p>
		<p> Adding a <code>class="bold"</code> to the table row ( &lt;tr&gt;). </p>

		<p class="accessibility">Accessibility requirement<br>Add a <code>scope="colgroup"</code> whenever you use a <code>colspan="x"</code>. </p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr class="bold">
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr class="bold">
							<td colSpan="4" scope="colgroup"> Aligned-left </td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Row Head</h2>
<!--   instructions -->
		<p class="accessibility">Accessibility requirement<br>Adding a <code> &lt;th scope="row"&gt;&lt;/th&gt;</code> to the first cell ( &lt;th&gt; or &lt;td&gt;) in a table row. <br /> <strong>Note:</strong> This does not change the appearance and is ony added for accessibility. </p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Row Indent</h2>
<!--   instructions -->
		<p> Adding a <code>class="level-1/2/3-indent"</code> to the first table cell. </p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row" class="level-1-indent"> Indent-one, aligned-left </th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row" class="level-2-indent"> Indent-two, aligned-left </th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row" class="level-3-indent"> Indent-three, aligned-left </th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Row (Horizontal) Divider</h2>
<!--   instructions -->
		<p> Adding a <code>class="divider"</code> to the table row. </p>

		<p class="accessibility">ACCESSIBILITY REQUIREMENT<br>Add a <code>scope="colgroup"</code> whenever you use a <code>colspan="x"</code>. </p>

		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<caption>Caption</caption>
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr class="divider">
							<th scope="row">Divider Row, Aligned-left</th>
							<td>Divider Row, Aligned-right</td>
							<td>Divider Row, Aligned-right</td>
							<td>Divider Row, Aligned-right</td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr class="divider">
							<td colSpan="4" scope="colgroup"> Divider </td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Row Total</h2>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr class="totals">
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Table Columns - Column Align</h2>
<!--   instructions -->
		<p> Adding a <code>class="align-left-col-1/2/3/4/5/6/7/8/9/10"</code> to the to the table class (Note, this may not have the desired effect if there are spanned columns). </p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width align-left-col-2">
					<thead>
						<tr>
							<th scope="col"><code>left aligned</code></th>
							<th scope="col"><code>left aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>left aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Column (Vertical) divider</h2>
<!--   instructions -->
		<p> Adding a <code>class="vertical-divider-after-col-1/2/3/4/5/6/7/8/9/10"</code> to the to the table class (Note, this may not have the desired effect if there are spanned columns). </p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width vertical-divider-after-col-1">
					<thead>
						<tr>
							<th scope="col"><code>left aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
							<th scope="col"><code>right aligned</code></th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr class="divider">
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
						<tr>
							<th scope="row"><code>left aligned</code></th>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
							<td><code>right aligned</code></td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
							<td scope="colgroup" colSpan="99" class="footnotes"> Footnotes: Aligned-left </td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Column Hide</h2>
<!--   instructions -->
		<p> Hiding a column (head, body and foot) can be accomplished by adding a <code>class="hide-col-1/2/3/4/5..."</code> to the table class. </p>
		<div class="example__preview">
			<h4>Before</h4>
			<div class="basic-table">
				<table class="basic-table full-width highlight-col-2 highlight-col-4">
					<thead>
						<tr>
							<th scope="col">Col-1</th>
							<th scope="col">Col-2</th>
							<th scope="col">Col-3</th>
							<th scope="col">Col-4</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Col-1</td>
							<td>Col-2</td>
							<td>Col-3</td>
							<td>Col-4</td>
						</tr>
						<tr>
							<td>Col-1</td>
							<td>Col-2</td>
							<td>Col-3</td>
							<td>Col-4</td>
						</tr>
					</tbody>
				</table>
			</div>
			<h4>After</h4>
			<div class="basic-table">
				<table class="basic-table full-width hide-col-2 hide-col-4 highlight-col-2 highlight-col-4">
					<thead>
						<tr>
							<th scope="col">Col-1</th>
							<th scope="col">Col-2</th>
							<th scope="col">Col-3</th>
							<th scope="col">Col-4</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Col-1</td>
							<td>Col-2</td>
							<td>Col-3</td>
							<td>Col-4</td>
						</tr>
						<tr>
							<td>Col-1</td>
							<td>Col-2</td>
							<td>Col-3</td>
							<td>Col-4</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Column Highlight</h2>
		<p> Highlighting a column can be accomplished by adding a <code>class="highlight-col-1/2/3/4/5..."</code> to the to the table class. </p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width highlight-col-2 highlight-col-4">
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>Col-1</td>
							<td>Col-2</td>
							<td>Col-3</td>
							<td>Col-4</td>
						</tr>
						<tr>
							<td>Col-1</td>
							<td>Col-2</td>
							<td>Col-3</td>
							<td>Col-4</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">FOOT</h2>
		<p><code>&lt;foot&gt;...&lt;/foot&gt;</code></p>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row">...</th>
							<td>...</td>
							<td>...</td>
							<td>...</td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
							<td scope="col"><code>left aligned</code></td>
							<td scope="col"><code>right aligned</code></td>
							<td scope="col"><code>right aligned</code></td>
							<td scope="col"><code>right aligned</code></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Footnotes</h2>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<thead>
						<tr>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th scope="row">...</th>
							<td>...</td>
							<td>...</td>
							<td>...</td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
							<td colSpan="99" scope="colgroup" class="footnotes">
								<ul class="footnotes">
									<li>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
									<li>Donec lorem massa, semper nec eros a, lacinia porttitor nunc.</li>
									<li>Phasellus ex dolor, ultricies eu ornare ut, placerat non sapien.</li>
									<li>Suspendisse sagittis risus eu sem suscipit sodales.</li>
									<li>Vivamus ligula turpis, aliquam et maximus vel, tempor sed lectus.</li>
									<li>Mauris quis posuere massa. Ut quis diam sed mi placerat efficitur eu sed felis.</li>
									<li>Aliquam ipsum metus, bibendum vel ipsum sed, lobortis fringilla sem.</li>
									<li>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</li>
								</ul>
							</td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</section>
	<section class="example" id="">
		<h2 class="example__title">Multiple Tables Stacked</h2>
		<div class="example__preview">
			<div class="basic-table">
				<table class="basic-table full-width">
					<caption>Table One</caption>
					<thead>
						<tr>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>...</td>
						</tr>
						<tr>
							<td>...</td>
						</tr>
					</tbody>
				</table>
				<table class="basic-table full-width">
					<caption>Table Two</caption>
					<thead>
						<tr>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>...</td>
						</tr>
						<tr>
							<td>...</td>
						</tr>
					</tbody>
				</table>
				<table class="basic-table full-width">
					<caption>Table Three</caption>
					<thead>
						<tr>
							<th scope="col">...</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<td>...</td>
						</tr>
						<tr>
							<td>...</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</section>
</div>