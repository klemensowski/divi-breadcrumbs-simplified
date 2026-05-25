function homeIcon() {
	return React.createElement(
		'svg',
		{
			className: 'dbs-breadcrumbs__home-icon',
			viewBox: '0 0 24 24',
			'aria-hidden': true,
			focusable: false,
		},
		React.createElement('path', {
			d: 'M3 11.5 12 4l9 7.5v8a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-8Z',
		})
	);
}

class Breadcrumbs extends React.Component {
	static slug = 'dbs_breadcrumbs';

	getItems() {
		const items = [];
		const includeHome = this.props.include_home !== 'off';
		const showCurrent = this.props.hide_current_page !== 'on';

		if (includeHome) {
			items.push({
				label: this.props.home_as_icon === 'on' ? homeIcon() : (this.props.home_text || 'Home'),
				url: '/',
			});
		}

		items.push({
			label: 'Parent Page',
			url: '#',
		});

		if (showCurrent) {
			items.push({
				label: 'Current Page',
				url: '',
			});
		}

		return items;
	}

	renderItem(item, index, total) {
		const isCurrent = index === total - 1;
		const clickable = this.props.clickable_pages !== 'off' && item.url && !isCurrent;
		const content = clickable
			? React.createElement('a', { className: 'dbs-breadcrumbs__link', href: item.url }, item.label)
			: React.createElement('span', null, item.label);

		return React.createElement(
			React.Fragment,
			{ key: 'crumb-' + index },
			React.createElement(
				'li',
				{
					className: 'dbs-breadcrumbs__item' + (isCurrent ? ' dbs-breadcrumbs__current' : ''),
				},
				content
			),
			index < total - 1
				? React.createElement(
					'li',
					{
						className: 'dbs-breadcrumbs__separator',
						'aria-hidden': true,
						key: 'separator-' + index,
					},
					this.props.separator || '>'
				)
				: null
		);
	}

	render() {
		const items = this.getItems();
		const backgroundLayout = ['light', 'dark'].includes(this.props.background_layout)
			? this.props.background_layout
			: 'light';
		const textColor = backgroundLayout === 'dark' ? 'light' : 'dark';
		const rawAlignment = ['left', 'center', 'right', 'justified', 'justify'].includes(this.props.text_orientation)
			? this.props.text_orientation
			: 'left';
		const alignment = rawAlignment === 'justify' ? 'justified' : rawAlignment;

		return React.createElement(
			'nav',
			{
				className: 'dbs-breadcrumbs-wrap',
				'aria-label': 'Breadcrumbs',
			},
			React.createElement(
				'ol',
				{
					className: 'dbs-breadcrumbs dbs-breadcrumbs--' + textColor + ' dbs-breadcrumbs--align-' + alignment,
				},
				items.map((item, index) => this.renderItem(item, index, items.length))
			)
		);
	}
}

export default Breadcrumbs;
