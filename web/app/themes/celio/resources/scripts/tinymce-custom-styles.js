(function() {
  if (typeof tinymce !== 'undefined') {
    tinymce.create('tinymce.plugins.customStyles', {
      init : function(ed, url) {
        ed.addButton('custom_background', {
          title : 'Surlignage',
          icon : 'backcolor',
          onclick : function() {
            ed.formatter.toggle('custom_background');
          }
        });
  
        ed.on('init', function() {
          this.formatter.register('custom_background', {
            inline: 'span',
            styles: { backgroundColor: '#000000', color: '#FFFFFF', padding: '1px 2px' } // Change this color to your desired background color
          });
        });
      },
      createControl : function(n, cm) {
        return null;
      }
    });
  
    tinymce.PluginManager.add('customStyles', tinymce.plugins.customStyles);
  }
})();