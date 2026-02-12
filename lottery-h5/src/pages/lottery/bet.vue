<template>
  <view class="bet-container">
    <view class="lottery-header">
      <text class="back-btn" @click="goBack">←</text>
      <text class="lottery-name">{{ lotteryName }}</text>
      <text class="period">第{{ currentPeriod }}期</text>
    </view>
    
    <view class="countdown-bar">
      <text class="label">距离开奖</text>
      <view class="countdown-time">
        <text class="time-item">{{ countdown }}</text>
      </view>
    </view>
    
    <view class="history-balls">
      <text class="history-label">上期开奖</text>
      <view class="balls-display">
        <text class="ball" v-for="(ball, idx) in lastResult" :key="idx">
          {{ ball }}
        </text>
      </view>
    </view>
    
    <view class="bet-area">
      <view class="bet-type-tabs">
        <view 
          class="type-tab" 
          :class="{ active: betType === 'digital' }"
          @click="betType = 'digital'"
        >
          数字选号
        </view>
        <view 
          class="type-tab" 
          :class="{ active: betType === 'size' }"
          @click="betType = 'size'"
        >
          大小单双
        </view>
        <view 
          class="type-tab" 
          :class="{ active: betType === 'dragon' }"
          @click="betType = 'dragon'"
        >
          龙虎斗
        </view>
      </view>
      
      <!-- 数字选号 -->
      <view class="bet-content" v-if="betType === 'digital'">
        <view class="position-selector">
          <view 
            class="position-item" 
            v-for="(pos, idx) in positions" 
            :key="idx"
            :class="{ selected: pos.selected }"
            @click="togglePosition(idx)"
          >
            {{ pos.name }}
          </view>
        </view>
        
        <view class="number-grid">
          <view 
            class="number-btn"
            v-for="n in 10"
            :key="n-1"
            :class="{ selected: selectedNumbers.includes(n-1) }"
            @click="toggleNumber(n-1)"
          >
            {{ n-1 }}
          </view>
        </view>
        
        <view class="bet-info">
          <text class="info-text">已选 {{ selectedNumbers.length }} 个号码</text>
          <text class="info-text">单注 {{ betAmount }} 元</text>
        </view>
      </view>
      
      <!-- 大小单双 -->
      <view class="bet-content" v-if="betType === 'size'">
        <view class="size-grid">
          <view class="size-item">
            <text class="size-label">第一球</text>
            <view class="size-btns">
              <view class="size-btn" :class="{ selected: sizeOptions[0].includes('大') }" @click="toggleSize(0, '大')">大</view>
              <view class="size-btn" :class="{ selected: sizeOptions[0].includes('小') }" @click="toggleSize(0, '小')">小</view>
              <view class="size-btn" :class="{ selected: sizeOptions[0].includes('单') }" @click="toggleSize(0, '单')">单</view>
              <view class="size-btn" :class="{ selected: sizeOptions[0].includes('双') }" @click="toggleSize(0, '双')">双</view>
            </view>
          </view>
        </view>
      </view>
    </view>
    
    <view class="bottom-bar">
      <view class="amount-selector">
        <text class="amount-label">投注金额</text>
        <view class="amount-btns">
          <view 
            class="amount-btn" 
            v-for="amt in [10, 50, 100, 500, 1000]"
            :key="amt"
            :class="{ selected: betAmount === amt }"
            @click="betAmount = amt"
          >
            {{ amt }}
          </view>
        </view>
      </view>
      
      <view class="action-bar">
        <view class="total-info">
          <text class="total-label">共 {{ totalBet }} 注</text>
          <text class="total-amount">¥{{ totalAmount }}</text>
        </view>
        <view class="confirm-btn" @click="confirmBet">确认投注</view>
      </view>
    </view>
    
    <TabBar />
  </view>
</template>

<script setup>
import { ref, computed } from 'vue'
import TabBar from '../../components/TabBar.vue'

const lotteryId = ref('')
const lotteryName = ref('')
const currentPeriod = ref('20260212024')
const countdown = ref('05:32')
const lastResult = ref([3, 8, 1, 9, 5])
const betType = ref('digital')
const betAmount = ref(10)
const selectedNumbers = ref([])
const sizeOptions = ref([[], [], [], [], []])

const positions = ref([
  { name: '万位', selected: true },
  { name: '千位', selected: true },
  { name: '百位', selected: true },
  { name: '十位', selected: true },
  { name: '个位', selected: true },
])

const totalBet = computed(() => {
  if (betType.value === 'digital') {
    return Math.pow(selectedNumbers.value.length, positions.value.filter(p => p.selected).length)
  }
  return 0
})

const totalAmount = computed(() => totalBet.value * betAmount.value)

const goBack = () => uni.navigateBack()

const togglePosition = (idx) => {
  positions.value[idx].selected = !positions.value[idx].selected
}

const toggleNumber = (num) => {
  const idx = selectedNumbers.value.indexOf(num)
  if (idx > -1) {
    selectedNumbers.value.splice(idx, 1)
  } else {
    selectedNumbers.value.push(num)
  }
}

const toggleSize = (pos, type) => {
  const arr = sizeOptions.value[pos]
  const idx = arr.indexOf(type)
  if (idx > -1) {
    arr.splice(idx, 1)
  } else {
    arr.push(type)
  }
}

const confirmBet = () => {
  if (totalBet.value === 0) {
    uni.showToast({ title: '请选择号码', icon: 'none' })
    return
  }
  uni.showModal({
    title: '确认投注',
    content: `共 ${totalBet.value} 注，金额 ¥${totalAmount.value}`,
    success: (res) => {
      if (res.confirm) {
        uni.showToast({ title: '投注成功', icon: 'success' })
        setTimeout(() => uni.navigateBack(), 1500)
      }
    }
  })
}
</script>

<style lang="scss" scoped>
.bet-container {
  padding-bottom: 280rpx;
}

.lottery-header {
  background: linear-gradient(135deg, #e74c3c, #c0392b);
  padding: 30rpx;
  display: flex;
  align-items: center;
  color: #fff;
  
  .back-btn {
    font-size: 36rpx;
    margin-right: 20rpx;
  }
  
  .lottery-name {
    font-size: 32rpx;
    font-weight: bold;
    flex: 1;
  }
  
  .period {
    font-size: 24rpx;
    opacity: 0.8;
  }
}

.countdown-bar {
  background: #fff;
  padding: 20rpx 30rpx;
  display: flex;
  align-items: center;
  justify-content: center;
  
  .label {
    font-size: 26rpx;
    color: #666;
    margin-right: 20rpx;
  }
  
  .countdown-time {
    background: #e74c3c;
    padding: 10rpx 20rpx;
    border-radius: 8rpx;
    
    .time-item {
      color: #fff;
      font-size: 28rpx;
      font-weight: bold;
    }
  }
}

.history-balls {
  background: #fff;
  padding: 30rpx;
  text-align: center;
  
  .history-label {
    font-size: 26rpx;
    color: #999;
    margin-bottom: 20rpx;
    display: block;
  }
  
  .balls-display {
    display: flex;
    justify-content: center;
    gap: 16rpx;
    
    .ball {
      width: 60rpx;
      height: 60rpx;
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: #fff;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 28rpx;
      font-weight: bold;
    }
  }
}

.bet-type-tabs {
  background: #fff;
  display: flex;
  border-bottom: 1rpx solid #eee;
  
  .type-tab {
    flex: 1;
    padding: 24rpx;
    text-align: center;
    font-size: 28rpx;
    color: #666;
    
    &.active {
      color: #e74c3c;
      border-bottom: 4rpx solid #e74c3c;
    }
  }
}

.bet-content {
  padding: 30rpx;
  background: #fff;
}

.position-selector {
  display: flex;
  flex-wrap: wrap;
  gap: 20rpx;
  margin-bottom: 30rpx;
  
  .position-item {
    padding: 16rpx 30rpx;
    border: 2rpx solid #ddd;
    border-radius: 8rpx;
    font-size: 26rpx;
    color: #666;
    
    &.selected {
      border-color: #e74c3c;
      background: rgba(231, 76, 60, 0.1);
      color: #e74c3c;
    }
  }
}

.number-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 16rpx;
  
  .number-btn {
    width: 100rpx;
    height: 100rpx;
    background: #f5f5f5;
    border-radius: 12rpx;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36rpx;
    font-weight: bold;
    color: #333;
    
    &.selected {
      background: linear-gradient(135deg, #e74c3c, #c0392b);
      color: #fff;
    }
  }
}

.bet-info {
  margin-top: 30rpx;
  display: flex;
  justify-content: space-between;
  
  .info-text {
    font-size: 26rpx;
    color: #999;
  }
}

.size-grid {
  .size-item {
    margin-bottom: 30rpx;
    
    .size-label {
      font-size: 28rpx;
      color: #333;
      margin-bottom: 16rpx;
      display: block;
    }
    
    .size-btns {
      display: flex;
      gap: 20rpx;
      
      .size-btn {
        width: 120rpx;
        height: 80rpx;
        background: #f5f5f5;
        border-radius: 10rpx;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28rpx;
        color: #333;
        
        &.selected {
          background: linear-gradient(135deg, #e74c3c, #c0392b);
          color: #fff;
        }
      }
    }
  }
}

.bottom-bar {
  position: fixed;
  bottom: 100rpx;
  left: 0;
  right: 0;
  background: #fff;
  border-top: 1rpx solid #eee;
}

.amount-selector {
  padding: 20rpx 30rpx;
  
  .amount-label {
    font-size: 26rpx;
    color: #666;
    margin-bottom: 16rpx;
    display: block;
  }
  
  .amount-btns {
    display: flex;
    gap: 16rpx;
    
    .amount-btn {
      padding: 12rpx 30rpx;
      background: #f5f5f5;
      border-radius: 8rpx;
      font-size: 26rpx;
      color: #666;
      
      &.selected {
        background: rgba(231, 76, 60, 0.1);
        color: #e74c3c;
      }
    }
  }
}

.action-bar {
  display: flex;
  align-items: center;
  border-top: 1rpx solid #eee;
  
  .total-info {
    flex: 1;
    padding: 20rpx 30rpx;
    
    .total-label {
      font-size: 26rpx;
      color: #999;
    }
    
    .total-amount {
      font-size: 36rpx;
      color: #e74c3c;
      font-weight: bold;
      margin-left: 20rpx;
    }
  }
  
  .confirm-btn {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: #fff;
    padding: 30rpx 60rpx;
    font-size: 32rpx;
  }
}
</style>
