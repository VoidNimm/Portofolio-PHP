// sanity-schemas/project.js

export default {
  name: 'project',
  title: 'Project',
  type: 'document',
  fields: [
    {
      name: 'title',
      title: 'Title',
      type: 'string',
      validation: Rule => Rule.required(),
    },
    {
      name: 'slug',
      title: 'Slug',
      type: 'slug',
      options: {
        source: 'title',
        maxLength: 96,
      },
      validation: Rule => Rule.required(),
    },
    {
      name: 'summary',
      title: 'Summary',
      type: 'text',
      description: 'A short, compelling summary of the project for the work grid.',
      rows: 3,
    },
    {
        name: 'role',
        title: 'My Role',
        type: 'string',
        description: 'e.g., Lead Developer, UI/UX Designer',
    },
    {
        name: 'stack',
        title: 'Tech Stack',
        type: 'array',
        of: [{type: 'string'}],
        options: {
            layout: 'tags'
        },
        description: 'List the technologies used in this project.',
    },
    {
      name: 'heroImage',
      title: 'Hero Image',
      type: 'image',
      description: 'The main image for the project, shown on the work grid and at the top of the case study.',
      options: {
        hotspot: true, // Enables cropping and placement of the image
      },
      validation: Rule => Rule.required(),
    },
    {
      name: 'gallery',
      title: 'Image Gallery',
      type: 'array',
      of: [
        {
          type: 'image',
          options: {hotspot: true},
          fields: [
            {
              name: 'caption',
              type: 'string',
              title: 'Caption',
              description: 'Optional caption for the image.',
            },
          ],
        },
      ],
      description: 'A gallery of images for the case study page.',
    },
    {
      name: 'body',
      title: 'Body Content',
      type: 'array',
      of: [
        {
          type: 'block', // For rich text (paragraphs, headings, lists)
        },
        {
          type: 'image', // Allows images to be embedded in the content
          options: {hotspot: true},
        },
      ],
      description: 'The main content of the case study (problem, solution, results).',
    },
    {
        name: 'projectUrl',
        title: 'Live Project URL',
        type: 'url',
    },
    {
        name: 'codeUrl',
        title: 'Source Code URL',
        type: 'url',
    },
  ],
  preview: {
    select: {
      title: 'title',
      media: 'heroImage',
    },
  },
};
