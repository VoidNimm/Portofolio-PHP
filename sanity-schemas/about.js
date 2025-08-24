// sanity-schemas/about.js

export default {
  name: 'about',
  title: 'About Page Content',
  type: 'document',
  // This makes it a "singleton" document, meaning there's only one in the studio
  __experimental_actions: [/*'create',*/ 'update', /*'delete',*/ 'publish'],
  fields: [
    {
      name: 'title',
      title: 'Title',
      type: 'string',
      initialValue: 'About Page',
      hidden: true, // Hide this from editors as it's just for internal reference
    },
    {
      name: 'profileImage',
      title: 'Profile Image',
      type: 'image',
      description: 'Your headshot or profile picture.',
      options: {
        hotspot: true,
      },
    },
    {
      name: 'bio',
      title: 'Biography',
      type: 'array',
      of: [
        {
          type: 'block',
          styles: [{title: 'Normal', value: 'normal'}],
          lists: [],
        },
      ],
      description: 'Your biography, to be displayed on the about page.',
    },
    {
      name: 'skills',
      title: 'Skills',
      type: 'array',
      of: [{type: 'string'}],
      options: {
        layout: 'tags',
      },
      description: 'A list of your key skills or technologies (e.g., PHP, JavaScript, Figma).',
    },
    {
      name: 'cvFile',
      title: 'CV (PDF File)',
      type: 'file',
      options: {
        accept: '.pdf',
      },
      description: 'Upload your CV in PDF format for visitors to download.',
    },
  ],
  preview: {
    select: {
      title: 'title',
      media: 'profileImage',
    },
  },
};
