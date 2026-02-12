import { createSSRApp } from 'vue'
import { createApp } from 'vue'
import App from './App.vue'
import request from './utils/request.js'

// 全局挂载
uni.$u = {}

export function createApp() {
  const app = createSSRApp(App)
  
  // 挂载请求
  app.config.globalProperties.$http = request
  uni.$http = request
  
  return {
    app,
    uni
  }
}
