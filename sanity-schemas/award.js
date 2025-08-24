// sanity-schemas/award.js

export default {
  name: 'award',
  title: 'Award',
  type: 'document',
  fields: [
    {
      name: 'year',
      title: 'Year',
      type: 'number',
      validation: Rule => Rule.required().integer().min(1990).max(new Date().getFullYear() + 1),
    },
    {
      name: 'name',
      title: 'Award Name',
      type: 'string',
      validation: Rule => Rule.required(),
    },
    {
      name: 'issuer',
      title: 'Issuer',
      type: 'string',
      description: 'The organization that gave the award (e.g., Awwwards, The Webby Awards).',
    },
    {
      name: 'url',
      title: 'URL',
      type: 'url',
      description: 'An optional link to the award page or announcement.',
    },
  ],
  orderings: [
    {
      title: 'Year, Newest First',
      name: 'yearDesc',
      by: [{field: 'year', direction: 'desc'}],
    },
  ],
  preview: {
    select: {
      title: 'name',
      subtitle: 'year',
    },
  },
};
