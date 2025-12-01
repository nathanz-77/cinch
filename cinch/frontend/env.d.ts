/// <reference types="vite/client" />

interface ImportMetaEnv {
  readonly VITE_CATALOG_API?: string
  readonly VITE_CHECKOUT_API?: string
  readonly VITE_EMAIL_API?: string
}

interface ImportMeta {
  readonly env: ImportMetaEnv
}

declare module '*.vue' {
  import { DefineComponent } from 'vue'
  const component: DefineComponent<{}, {}, any>
  export default component
}
