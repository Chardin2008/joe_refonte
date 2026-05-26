(function (blocks, element, i18n, components, blockEditor) {
  const el = element.createElement;
  const __ = i18n.__;
  const TextControl = components.TextControl;
  const TextareaControl = components.TextareaControl;
  const PanelBody = components.PanelBody;
  const InspectorControls = blockEditor.InspectorControls;

  const sections = window.joeSeoDiagnosticSections || {};
  const icons = {
    loader: 'performance',
    hero: 'visibility',
    selfcity: 'chart-line',
    problem: 'warning',
    diagnostic: 'search',
    method: 'networking',
    about: 'businessperson',
    form: 'email',
    'final-cta': 'megaphone',
  };

  const getFieldValue = (content, fields, fieldKey) => {
    if (!fields[fieldKey]) {
      return '';
    }

    return Object.prototype.hasOwnProperty.call(content, fieldKey)
      ? content[fieldKey]
      : fields[fieldKey].default || '';
  };

  const getPreviewKicker = (slug, content, fields) => {
    if (fields.eyebrow) {
      return getFieldValue(content, fields, 'eyebrow');
    }

    if (fields.loader_query) {
      return getFieldValue(content, fields, 'loader_query');
    }

    return __('Section', 'joe-seo-diagnostic');
  };

  const getPreviewTitle = (slug, content, fields) => {
    if (fields.title) {
      return getFieldValue(content, fields, 'title');
    }

    if (fields.loader_text) {
      return getFieldValue(content, fields, 'loader_text');
    }

    return sections[slug].title;
  };

  Object.keys(sections).forEach((slug) => {
    const section = sections[slug];
    const fields = section.fields || {};
    const shortTitle = section.title.replace(/^Accueil\s-\s/, '');

    blocks.registerBlockType(`joe-seo/${slug}`, {
      title: section.title,
      description: section.description,
      category: 'joe-seo-diagnostic',
      icon: icons[slug] || 'admin-page',
      attributes: {
        content: {
          type: 'object',
          default: {},
        },
      },
      supports: {
        html: false,
        reusable: false,
      },
      edit: function (props) {
        const content = props.attributes.content || {};
        const fieldControls = Object.keys(fields).map((fieldKey) => {
          const field = fields[fieldKey];
          const value = getFieldValue(content, fields, fieldKey);
          const updateField = (nextValue) => {
            props.setAttributes({
              content: {
                ...content,
                [fieldKey]: nextValue,
              },
            });
          };
          const Control = field.type === 'textarea' ? TextareaControl : TextControl;

          return el(Control, {
            key: fieldKey,
            label: field.label,
            value,
            rows: field.type === 'textarea' ? 5 : undefined,
            help: field.allow_html
              ? __('HTML simple autorisé pour ce champ.', 'joe-seo-diagnostic')
              : undefined,
            onChange: updateField,
          });
        });

        return [
          el(
            InspectorControls,
            { key: 'inspector' },
            el(
              PanelBody,
              {
                title: `${__('Contenu', 'joe-seo-diagnostic')} - ${shortTitle}`,
                initialOpen: true,
                className: 'joe-editor-fields-panel',
              },
              el('div', { className: 'joe-editor-field-grid' }, fieldControls)
            )
          ),
          el(
            'section',
            { className: 'joe-editor-section-card', key: 'preview' },
            el('div', { className: `joe-editor-section-icon dashicons dashicons-${icons[slug] || 'admin-page'}` }),
            el('span', { className: 'joe-editor-section-kicker' }, getPreviewKicker(slug, content, fields)),
            el('strong', null, getPreviewTitle(slug, content, fields)),
            el(
              'p',
              null,
              __('Modifiez cette section dans le panneau de droite. Le design public reste celui du thème.', 'joe-seo-diagnostic')
            ),
            el('small', null, section.description)
          ),
        ];
      },
      save: function () {
        return null;
      },
    });
  });
})(window.wp.blocks, window.wp.element, window.wp.i18n, window.wp.components, window.wp.blockEditor);
