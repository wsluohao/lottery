<template>
  <view class="login-container">
    <view class="logo-area">
      <view class="logo">💰</view>
      <text class="title">旺财彩票</text>
      <text class="subtitle">安全 · 便捷 · 高赔率</text>
    </view>
    
    <view class="form-area">
      <view class="input-group">
        <text class="label">手机号</text>
        <input 
          class="input" 
          type="number" 
          v-model="form.mobile" 
          placeholder="请输入手机号"
          maxlength="11"
        />
      </view>
      
      <view class="input-group">
        <text class="label">密码</text>
        <input 
          class="input" 
          type="password" 
          v-model="form.password" 
          placeholder="请输入密码"
        />
      </view>
      
      <button class="btn-primary" @click="handleLogin" :loading="loading">
        登录
      </button>
      
      <view class="links">
        <text @click="toRegister">快速注册</text>
        <text>忘记密码?</text>
      </view>
    </view>
  </view>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { login } from '../../api/index.js'

const form = reactive({
  mobile: '',
  password: ''
})
const loading = ref(false)

const handleLogin = async () => {
  if (!form.mobile || form.mobile.length !== 11) {
    uni.showToast({ title: '请输入正确手机号', icon: 'none' })
    return
  }
  if (!form.password) {
    uni.showToast({ title: '请输入密码', icon: 'none' })
    return
  }
  
  loading.value = true
  try {
    const res = await login(form)
    uni.setStorageSync('token', res.token)
    uni.setStorageSync('userInfo', res.user)
    uni.reLaunch({ url: '/pages/home/index' })
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

const toRegister = () => {
  uni.showToast({ title: '注册功能开发中', icon: 'none' })
}
</script>

<style lang="scss" scoped>
.login-container {
  min-height: 100vh;
  background: linear-gradient(180deg, #e74c3c 0%, #c0392b 100%);
  padding: 60rpx 40rpx;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.logo-area {
  text-align: center;
  margin-bottom: 80rpx;
  
  .logo {
    font-size: 120rpx;
    margin-bottom: 20rpx;
  }
  
  .title {
    display: block;
    font-size: 48rpx;
    font-weight: bold;
    color: #fff;
    margin-bottom: 10rpx;
  }
  
  .subtitle {
    font-size: 24rpx;
    color: rgba(255,255,255,0.8);
  }
}

.form-area {
  background: #fff;
  border-radius: 20rpx;
  padding: 40rpx;
}

.input-group {
  margin-bottom: 30rpx;
  
  .label {
    display: block;
    font-size: 28rpx;
    color: #333;
    margin-bottom: 10rpx;
  }
  
  .input {
    width: 100%;
    height: 88rpx;
    border: 2rpx solid #eee;
    border-radius: 10rpx;
    padding: 0 20rpx;
    font-size: 28rpx;
    box-sizing: border-box;
    
    &:focus {
      border-color: #e74c3c;
    }
  }
}

.btn-primary {
  width: 100%;
  height: 88rpx;
  background: #e74c3c;
  color: #fff;
  border-radius: 10rpx;
  font-size: 32rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  border: none;
  
  &:active {
    background: #c0392b;
  }
}

.links {
  display: flex;
  justify-content: space-between;
  margin-top: 30rpx;
  
  text {
    font-size: 26rpx;
    color: #666;
  }
}
</style>
