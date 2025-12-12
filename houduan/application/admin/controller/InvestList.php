<?php

// +----------------------------------------------------------------------
// | ThinkAdmin
// +----------------------------------------------------------------------
// | 版权所有 2014~2019 广州楚才信息科技有限公司 [ http://www.cuci.cc ]
// +----------------------------------------------------------------------
// | 官方网站: http://demo.thinkadmin.top
// +----------------------------------------------------------------------
// | 开源协议 ( https://mit-license.org )
// +----------------------------------------------------------------------
// | gitee 代码仓库：https://gitee.com/zoujingli/ThinkAdmin
// | github 代码仓库：https://github.com/zoujingli/ThinkAdmin
// +----------------------------------------------------------------------

namespace app\admin\controller;

use library\Controller;
use think\Db;

/**
 * 还款详情
 * Class Item
 * @package app\admin\controller
 */
class InvestList extends Controller
{
    /**
     * 绑定数据表
     * @var string
     */
    protected $table = 'LcInvestOrder';

    /**
     * 还款详情
     * @auth true
     * @menu true
     * @throws \think\Exception
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     * @throws \think\exception\PDOException
     */
    public function index()
    {
        $this->title = '已派订单';
        $query = $this->_query($this->table)->alias('i')->field('i.*,u.phone,u.name');
        $query->join('lc_user u','i.uid=u.id')->equal('i.pid#i_iid')->like('i.zh_cn#i_zh_cn,u.phone#u_phone')->dateBetween('i.time1#i_time1')->order('i.id desc')->where('type',0)->page();
    }
    
    public function remove()
    {
        $id = $this->request->param('id');
        $item = Db::name('LcInvestOrder')->where(['id'=>$id])->find();
        Db::name('LcInvest')->where(['id'=>$item['pid']])->data(['status' => 0])->update();
        
        $this->_delete($this->table);
    }
    //消费派单
    public function xiaofei()
    {
        $pid = $this->request->param('id');//此id不是post中数据，是html url中数据
        $item = Db::name('LcInvestOrder')->where(['id'=>$pid])->find();
        
        if ($this->request->isPost()) {
            $type = $this->request->param('type');;
            $num = $this->request->param('num');//房间数量
            $money = $this->request->param('money');//房间单价
            if($num < 1){
                $this->error('请输入正确数量！');
            }
            //佣金计算
            $pay = round($num*$money*10)/100;
            $uid = $item['uid'];
            $data = [
                    'uid' => $item['uid'],
                    'pid' => $item['pid'],//投资项目订单id，非项目id
                    'fid' => $pid,
                    'type' => $type,
                    'num' => $num,
                    'money' => $money,
                    'pay' => $pay,
                    'zongjia' => $num*$money,
                    'status' => 0,
                    'time' => time(),
                ];
            $resid = Db::name('LcInvestOrder')->insertGetId($data);
            //更新项目状态为待支付
            Db::name('LcInvest')->where(['id'=>$item['pid']])->data(['status' => 2])->update();
            
            
            if($resid){
                $this->success('派单成功');
            }
        }
        $this->selectdata = Db::name('LcPaidanmsg')->select();
        $this->fid = $pid;
        $this->shouyi = 10;
        $this->_form($this->table, 'xiaofei');
    }
    //消费内容
    public function detail()
    {
        $pid = $this->request->param('id');//此id不是post中数据，是html url中数据
        $this->list = Db::name('LcInvestOrder')->alias('i')->where('i.fid',$pid)->join('lc_paidanmsg m','i.type=m.id')->field('i.*,m.zh_cn')->select();
        $this->_form('LcPaidanmsg', 'detail');
    }
    //退房操作
    public function resume()
    {
        $id = $this->request->param('id');
        $itemorder = Db::name('LcInvestOrder')->where(['id'=>$id])->find();
        $item = Db::name('LcInvest')->where(['id'=>$itemorder['pid']])->find();
        
        $itemdetail = Db::name('LcInvestOrder')->where(['fid'=>$id,'status'=>0])->find();
        if($itemdetail){
            $this->error('该房间消费品未支付！');
        }
        //加钱包日志
        $uid = $item['uid'];
        addFinance($item['uid'], $itemorder['pay'], 1, 
            '房间',
            "房間",
            "Room",
            "ห้อง",
            "Phòng",
            "部屋",
            "방",
            "Bilik",
            "Ruang",
            "","",11
        );
        
        Db::name('LcInvestOrder')->where(['id'=>$id])->data(['status'=>1,'tftime'=>time()])->update();
        Db::name('LcInvestOrder')->where(['fid'=>$id])->data(['tstatus'=>1,'tftime'=>time()])->update();
        $LcTips194 = Db::name('LcTips')->where(['id' => '194']);
        //返还房间消费品本金
        $zongjia = 0;
        $zongjialist = Db::name('LcInvestOrder')->where('uid', $uid)->where('fid', $id)->select();
        foreach($zongjialist as $key => $value){
            $zongjia = $zongjia + $value['num'] * $value['money'];
        }
        $item['money'] = $zongjia;
        if($zongjia > 0){
            setNumber('LcUser', 'money', $zongjia, 1, "id = $uid");
            addFinance($uid, $zongjia, 1, 
                    '《' . $item['zh_cn'] . '》房间，'.$LcTips194->value("zh_cn"),
                    '《' . $item['zh_hk'] . '》房間，'.$LcTips194->value("zh_hk"),
                    '《' . $item['en_us'] . '》Room，'.$LcTips194->value("en_us"),
                    '《' . $item['th_th'] . '》ห้อ，'.$LcTips194->value("th_th"),
                    '《' . $item['vi_vn'] . '》Phòng，'.$LcTips194->value("vi_vn"),
                    '《' . $item['ja_jp'] . '》部屋，'.$LcTips194->value("ja_jp"),
                    '《' . $item['ko_kr'] . '》방，'.$LcTips194->value("ko_kr"),
                    '《' . $item['ms_my'] . '》Bilik，'.$LcTips194->value("ms_my"),
                    '《' . $item['id_id'] . '》Ruang，'.$LcTips194->value("id_id"),
                    "","",6
                );
        }
        
            
        $pay = $itemorder['pay'] + $itemorder['num'] * $itemorder['money'];
        setNumber('LcUser', 'money', $pay, 1, "id = $uid");
        Db::name('LcInvest')->where(['id'=>$itemorder['pid']])->data(['pay' => $itemorder['pay'] + $item['pay']])->update();
        //增加本金返还流水
            $benjin = $itemorder['num'] * $itemorder['money'];
            addFinance($uid, $benjin, 1, 
                '《' . $item['zh_cn'] . '》，'.$LcTips194->value("zh_cn"),
                '《' . $item['zh_hk'] . '》，'.$LcTips194->value("zh_hk"),
                '《' . $item['en_us'] . '》，'.$LcTips194->value("en_us"),
                '《' . $item['th_th'] . '》，'.$LcTips194->value("th_th"),
                '《' . $item['vi_vn'] . '》，'.$LcTips194->value("vi_vn"),
                '《' . $item['ja_jp'] . '》，'.$LcTips194->value("ja_jp"),
                '《' . $item['ko_kr'] . '》，'.$LcTips194->value("ko_kr"),
                '《' . $item['ms_my'] . '》，'.$LcTips194->value("ms_my"),
                '《' . $item['id_id'] . '》，'.$LcTips194->value("id_id"),
                "","",6
            );
            //三级反佣（反房间本金，不反消费品本金和利润）
            setRechargeReward($uid, $benjin);
            
            $this->success('退房成功');
    }
    

    /**
     * 数据列表处理
     * @param array $data
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\ModelNotFoundException
     * @throws \think\exception\DbException
     */
    protected function _index_page_filter(&$data)
    {
        $this->refund = sprintf("%.2f",Db::name('LcInvestList')->where("status = 1 AND pay1 > 0")->sum('pay1'));
        $datalog = ['0'=>'房间','1'=>'酒水','2'=>'早餐','3'=>'洗浴用品'];
        foreach($data as &$vo){
            $vo['mingzi'] = Db::name('LcInvest')->where(['id'=>$vo['pid']])->value('zh_cn');
            $vo['type'] = $datalog[$vo['type']];
            $vo['money'] = $vo['money']*$vo['num'];
            $vo['time'] = date('Y-m-d H:i:s',$vo['time']);
            if($vo['zftime']) $vo['zftime'] = date('Y-m-d H:i:s',$vo['zftime']);
            if($vo['tftime']) $vo['tftime'] = date('Y-m-d H:i:s',$vo['tftime']);
            if($vo['status'] == 2){
                $vo['fnpay'] = $vo['zongjia'];
            }else{
                $vo['fnpay'] = 0;
            }
            $vo['xnpay'] = sprintf("%.2f",Db::name('LcInvestOrder')->where('fid',$vo['id'])->where("type > 0 AND status = 0")->sum('zongjia'));
            $daifua = sprintf("%.2f",Db::name('LcInvestOrder')->where('uid',$vo['uid'])->where("type = 0 AND status = 2")->sum('zongjia'));
            $daifub = sprintf("%.2f",Db::name('LcInvestOrder')->where('uid',$vo['uid'])->where("type > 0 AND status = 0")->sum('zongjia'));
            $vo['daifu'] = $daifua + $daifub;
            // if($vo['status'] == 1){
            //     $vo['status'] = '完成';
            // }elseif($vo['status'] == 2){
            //     $vo['status'] = '待支付';
            // }else{
            //     $vo['status'] = '进行中';
            // }
        }
    }
}
