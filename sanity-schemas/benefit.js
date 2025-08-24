// sanity-schemas/benefit.js

export default {
  name: 'benefit',
  title: 'Benefit / Capability',
  type: 'document',
  fields: [
    {
      name: 'title',
      title: 'Title',
      type: 'string',
      validation: Rule => Rule.required(),
    },
    {
      name: 'icon',
      title: 'Icon Identifier',
      type: 'string',
      description: 'A unique name to identify the icon, e.g., "icon-creative" or "icon-clock". This will be used to render the correct SVG icon in the frontend.',
      validation: Rule => Rule.required(),
    },
    {
      name: 'description',
      title: 'Description',
      type: 'text',
      rows: 3,
      validation: Rule => Rule.required(),
    },
    {
        name: 'sortOrder',
        title: 'Sort Order',
        type: 'number',
        description: 'A number to manually sort the benefits. Lower numbers appear first.',
    }
  ],
  orderings: [
    {
      title: 'Manual Sort Order',
      name: 'sortOrderAsc',
      by: [{field: 'sortOrder', direction: 'asc'}],
    },
  ],
  preview: {
    select: {
      title: 'title',
      subtitle: 'description',
    },
  },
};
