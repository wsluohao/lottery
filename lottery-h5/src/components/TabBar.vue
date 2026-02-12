<template>
  <view class="tabbar">
    <view 
      class="tab-item" 
      v-for="(item, index) in tabList" 
      :key="index"
      @click="switchTab(item.pagePath)"
    >
      <text class="tab-icon">{{ item.icon }}</text>
      <text class="tab-name" :class="{ active: currentPath === item.pagePath }">
        {{ item.text }}
      </text>
    </view>
  </view>
</template>

<script setup>
import { ref, onMounted } from 'vue'

const currentPath = ref('/pages/home/index')

const tabList = [
  { pagePath: '/pages/home/index', text: '首页', icon: '🏠' },
  { pagePath: '/pages/lottery/index', text: '购彩', icon: '🎯' },
  { pagePath: '/pages/order/index', text: '订单', icon: '📋' },
  { pagePath: '/pages/profile/index', text: '我的', icon: '👤' },
]

onMounted(() => {
  const pages = getCurrentPages()
  if (pages.length > 0) {
    currentPath.value = '/' + pages[pages.length - 1].route
  }
})

const switchTab = (path) => {
  if (currentPath.value === path) return
  uni.switchTab({ url: path })
}
</script>

<style lang="scss" scoped>
.tabbar {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  height: 100rpx;
  background: #fff;
  display: flex;
  border-top: 1rpx solid #eee;
  padding-bottom: env(safe-area-inset-bottom);
  z-index: 999;
}

.tab-item {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  
  .tab-icon {
    font-size: 40rpx;
    margin-bottom: 6rpx;
  }
  
  .tab-name {
    font-size: 22rpx;
    color: #999;
    
    &.active {
      color: #e74c3c;
    }
  }
}
</style>
