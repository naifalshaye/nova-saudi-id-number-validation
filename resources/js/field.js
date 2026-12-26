import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
  app.component('index-saudi_id_number', IndexField)
  app.component('detail-saudi_id_number', DetailField)
  app.component('form-saudi_id_number', FormField)
})
