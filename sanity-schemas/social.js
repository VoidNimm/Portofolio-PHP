// sanity-schemas/social.js

export default {
  name: 'social',
  title: 'Social Link',
  type: 'document',
  fields: [
    {
      name: 'platform',
      title: 'Platform',
      type: 'string',
      description: 'The name of the social media platform (e.g., GitHub, LinkedIn, X).',
      validation: Rule => Rule.required(),
    },
    {
      name: 'url',
      title: 'URL',
      type: 'url',
      description: 'The full URL to your profile on the platform.',
      validation: Rule => Rule.required(),
    },
    {
      name: 'sortOrder',
      title: 'Sort Order',
      type: 'number',
      description: 'A number to manually sort the links. Lower numbers appear first.',
    },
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
      title: 'platform',
      subtitle: 'url',
    },
  },
};
