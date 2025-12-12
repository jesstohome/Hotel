<template>
    <div class="basic_wrap">
        <div class="red_top_bg">
            <div class="back_left" @click="$router.back()"></div>
            <div class="big_tit">{{$t('dengji')}}</div>
        </div>
		<div style="height: 50px;"></div>
		<div>
			<div v-for="(list,index) in data" style="height: 150px;margin: 15px;border-radius: 15px;" :class="'backcolor' + index">
				<div style="display: flex;justify-content: space-between;">
					<div style="padding: 20px;font-size: 16px;line-height: 40px;">
						<div style="font-size: 20px;">{{list.name}}</div>
						<div>{{$t('lirun')}}：{{Math.floor(list.rate)}}%</div>
					</div>
					<div>
						<img :src="img[index]" alt="" style="width: 120px;" />
					</div>
				</div>
				<div style="padding-left: 20px;font-size: 16px;">{{$t('cunkuan')}}：{{list.value}} USD</div>
			</div>
		</div>
    </div>
</template>

<script>
    import Vue from 'vue';
    import Fetch from '../../utils/fetch'
    import {
        DropdownMenu,
        DropdownItem
    } from 'vant';

    import { Empty } from 'vant';

    Vue.use(Empty);
    Vue.use(DropdownMenu).use(DropdownItem);

    export default {
        name: "rechargeRecord",
        data() {
            return {
				lang:this.$i18n.locale||"zh_cn",
                data: [],
				img:[					
					require('../images/user/vip/vip0.png'),
					require('../images/user/vip/vip1.png'),
					require('../images/user/vip/vip2.png'),
					require('../images/user/vip/vip3.png'),
					require('../images/user/vip/vip4.png'),
					require('../images/user/vip/vip5.png'),
					require('../images/user/vip/vip6.png'),
					require('../images/user/vip/vip7.png'),
					]
            };
        },
        created() {
            this.$parent.footer('user', false);
        },
        mounted() {
            Fetch('/user/vip',{
                reason_id: 1
            }).then(r => {
                this.data = r.data
            })
        },
        methods: {
        }
    };
</script>

<style lang="less" scoped>
    .red_top_bg {
        // background-image: url(../images/user/moneybag/bg.png);
        position: fixed;
    	background-position: center;
    	background-repeat: no-repeat;
    	background-size: 100% 100%;
    }
	.backcolor0{
		background: linear-gradient(to bottom, #ad9d51, #ffffff 120%);
	}
	.backcolor1{
		background: linear-gradient(to bottom, #ebff00, #ffffff 120%);
	}
	.backcolor2{
		background: linear-gradient(to bottom, #fba000, #ffffff 120%);
	}
	.backcolor3{
		background: linear-gradient(to bottom, #de4141, #ffffff 120%);
	}
	.backcolor4{
		background: linear-gradient(to bottom, #d86aff, #ffffff 120%);
	}
	.backcolor5{
		background: linear-gradient(to bottom, #4cd2f8, #ffffff 120%);
	}
	.backcolor6{
		background: linear-gradient(to bottom, #d832ff, #ffffff 120%);
	}
	.backcolor7{
		background: linear-gradient(to bottom, #fdff00, #ffffff 120%);
	}
</style>
