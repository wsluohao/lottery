<template>
  <view class="app">
    <RouterView />
  </view>
</template>

<script setup>
import { onLaunch, onShow, onHide } from '@dcloudio/uni-app'

onLaunch(() => {
  console.log('App Launch')
  // 检查登录状态
  const token = uni.getStorageSync('token')
  if (!token) {
    uni.reLaunch({ url: '/pages/login/index' })
  }
})

onShow(() => {
  console.log('App Show')
})

onHide(() => {
  console.log('App Hide')
})
</script>

<style>
/* 全局样式 */
page {
  background-color: #f5f5f5;
  font-size: 28rpx;
  color: #333;
}

/* 常用颜色变量 */
:root {
  --primary-color: #e74c3c;
  --secondary-color: #f39c12;
  --text-color: #333333;
  --light-text: #999999;
  --bg-color: #f5f5f5;
  --white: #ffffff;
}
</style>
