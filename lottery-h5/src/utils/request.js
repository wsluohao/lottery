/**
 * 请求封装
 */

const BASE_URL = 'http://你的域名/api.php'

const request = {
  // GET 请求
  async get(url, data = {}) {
    return this.request('GET', url, data)
  },
  
  // POST 请求
  async post(url, data = {}) {
    return this.request('POST', url, data)
  },
  
  // 基础请求方法
  async method(method, url, data = {}) {
    const token = uni.getStorageSync('token') || ''
    
    const header = {
      'Content-Type': 'application/json',
      'Authorization': token ? `Bearer ${token}` : ''
    }
    
    try {
      const res = await uni.request({
        url: BASE_URL + url,
        method,
        data,
        header
      })
      
      if (res[1].statusCode === 200) {
        const data = res[1].data
        if (data.code === 0) {
          return data.data
        } else {
          uni.showToast({
            title: data.message || '请求失败',
            icon: 'none'
          })
          return Promise.reject(data)
        }
      } else {
        uni.showToast({
          title: '网络错误',
          icon: 'none'
        })
        return Promise.reject(res[1])
      }
    } catch (error) {
      console.error('请求错误:', error)
      return Promise.reject(error)
    }
  },
  
  // 便捷方法
  request(method, url, data) {
    return this.method(method, url, data)
  }
}

export default request
