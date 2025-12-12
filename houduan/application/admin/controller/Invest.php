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
 * 已投项目管理
 * Class Item
 * @package app\admin\controller
 */
class Invest extends Controller
{
    /**
     * 绑定数据表
     * @var string
     */
    protected $table = 'LcInvest';

    /**
     * 已投项目管理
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
        $this->title = '已投项目管理';
        $query = $this->_query($this->table)->alias('i')->field('i.*,u.phone,u.name');
        $query->join('lc_user u','i.uid=u.id')->like('i.zh_cn#i_zh_cn,u.phone#u_phone')->dateBetween('i.time#i_time')->order('i.id desc')->page();
    }
    public function paidanmsg()
    {
        $this->title = '消费项目列表';
        $this->_query('LcPaidanmsg')->order('id desc')->page();
    }
    public function addmsg()
    {
        $this->title = '添加消费项目';
        $this->_form('LcPaidanmsg', 'msgform');
    }
    public function deletemsg()
    {
        $this->_delete('LcPaidanmsg');
    }
    public function editmsg()
    {
        $this->title = '编辑消费项目';
        $this->_form('LcPaidanmsg', 'msgform');
    }
    /**
     * 表单数据处理
     * @param array $vo
     * @throws \ReflectionException
     */
    protected function _form_filter(&$vo){
        if (empty($vo['add_time'])) $vo['add_time'] = date("Y-m-d H:i:s");
    }
    public function horder()
    {
        $pid = $this->request->param('id');//此id不是post中数据，是html url中数据
        $item = Db::name('LcInvest')->where(['id'=>$pid])->find();
        //计算当前项目房间剩余天数
        $itemorder = Db::name('LcInvestOrder')->where('pid',$pid)->where('type',0)->sum('num');
        $itemday = $item['day'] - $itemorder;
        
        if ($this->request->isPost()) {
            $type = 0;
            $num = $this->request->param('num');//房间数量
            $money = $this->request->param('money');//房间单价
            // $jnum = $this->request->param('jnum');//酒水数j量
            // $jmoney = $this->request->param('jmoney');//酒水单价
            // $znum = $this->request->param('znum');//早餐数量
            // $zmoney = $this->request->param('zmoney');//早餐单价
            // $xnum = $this->request->param('xnum');//洗浴用品数量
            // $xmoney = $this->request->param('xmoney');//洗浴用品单价
            if($type == 0 && $num > $itemday){
                $this->error('房间数量超出！');
            }
            if($num < 1){
                $this->error('请输入正确数量！');
            }
            //佣金计算
            $pay = round($num*$money*$item['rate'])/100;
            // $jpay = round($jnum*$jmoney*$item['rate'])/100;
            // $zpay = round($znum*$zmoney*$item['rate'])/100;
            // $xpay = round($xnum*$xmoney*$item['rate'])/100;
            $uid = $item['uid'];
            $status = 2;
            // if($type != 0){
            //     $status = 1;
            //     //消耗品直接给佣金
            //     Db::name('LcInvest')->where(['id'=>$pid])->data(['pay' => $pay + $item['pay']])->update();
            //     //$zh_cn,$zh_hk,$en_us,$th_th,$vi_vn,$ja_jp,$ko_kr,$ms_my
            //     $datalog = ['0'=>'房间','1'=>'酒水','2'=>'早餐','3'=>'洗浴用品'];
            //     $dataloga = ['0'=>'房間','1'=>'酒水','2'=>'早餐','3'=>'盥洗用品'];
            //     $datalogb = ['0'=>'Room','1'=>'Drinks','2'=>'Breakfast','3'=>'Toiletries'];
            //     $datalogc = ['0'=>'ห้อ','1'=>'Drinks','2'=>'Breakfast','3'=>'Toiletries'];
            //     $datalogd = ['0'=>'Phòng','1'=>'Drinks','2'=>'Breakfast','3'=>'Toiletries'];
            //     $dataloge = ['0'=>'部屋','1'=>'飲み物','2'=>'朝食','3'=>'バスアメニティ'];
            //     $datalogf = ['0'=>'방','1'=>'음료수','2'=>'아침','3'=>'세면도구'];
            //     $datalogg = ['0'=>'Bilik','1'=>'minuman','2'=>'Breakfast','3'=>'Toiletries'];
            //     addFinance($item['uid'], $pay, 1, 
            //     $datalog[$type],
            //     $dataloga[$type],
            //     $datalogb[$type],
            //     $datalogc[$type],
            //     $datalogd[$type],
            //     $dataloge[$type],
            //     $datalogf[$type],
            //     $datalogg[$type],
            //     "","",11
            //     );
            //     setNumber('LcUser', 'money', $pay, 1, "id = $uid");
            // }
            $data = [
                    'uid' => $item['uid'],
                    'pid' => $pid,//投资项目订单id，非项目id
                    'type' => 0,
                    'num' => $num,
                    'money' => $money,
                    'pay' => $pay,
                    'zongjia' => $num*$money,
                    'status' => $status,
                    'time' => time(),
                ];
            $resid = Db::name('LcInvestOrder')->insertGetId($data);
            if($resid){
                // $alldata = [
                //     ['uid' => $item['uid'],'pid' => $pid,'fid' => $resid,'type' => 1,'num' => $jnum,'money' => $jmoney,'pay' => $jpay,'status' => 0,'time' => time()],
                //     ['uid' => $item['uid'],'pid' => $pid,'fid' => $resid,'type' => 2,'num' => $znum,'money' => $zmoney,'pay' => $zpay,'status' => 0,'time' => time()],
                //     ['uid' => $item['uid'],'pid' => $pid,'fid' => $resid,'type' => 3,'num' => $xnum,'money' => $xmoney,'pay' => $xpay,'status' => 0,'time' => time()],
                // ];
                // Db::name('LcInvestOrder')->insertAll($alldata);
                //根据剩余房间数量关闭派单
                // if($num == $itemday){
                //     Db::name('LcInvest')->where(['id'=>$pid])->data(['status' => 1])->update();
                // }
                Db::name('LcInvest')->where(['id'=>$pid])->data(['status' => 2])->update();
                $this->success('派单成功');
            }
        }
        $this->pid = $pid;
        $this->day = $itemday;
        if($item['day'] == 0){
            $this->omoney = 0;
        }else{
         $this->omoney = $item['money'] / $item['day'];   
        }
        
        $this->shouyi = $item['rate'];
        $this->_form($this->table, 'horder');
    }
    
    //增加房间
    public function addhome()
    {
        $pid = $this->request->param('id');//此id不是post中数据，是html url中数据
        $item = Db::name('LcInvest')->where(['id'=>$pid])->find();
        $xiangmu = Db::name('LcItem')->where(['id'=>$item['pid']])->find();
        
        if ($this->request->isPost()) {
            $num = $this->request->param('num');//房间数量
            $money = $this->request->param('money');//房间单价
            $data = [
                    'day' => $num,
                    'money' => $num * $money
                ];
            $resid = Db::name('LcInvest')->where('id',$pid)->update($data);
            if($resid){
                $this->success('设置成功');
            }
        }
        $this->pid = $pid;
        $this->day = $item['day'];
        $this->omoney = $xiangmu['num'];   
        $this->shouyi = $item['rate'];
        $this->_form($this->table, 'addhome');
    }
    //取消订单
    public function quxiao()
    {
        $id = $this->request->param('id');
        Db::name('LcInvest')->where(['id'=>$id])->data(['status' => 7])->update();
        
        $this->success('已取消该订单');
    }
    
    //退房操作
    public function resume()
    {
        $id = $this->request->param('id');
        $itemorder = Db::name('LcInvest')->where(['id'=>$id])->find();
        if($itemorder['status'] != 0){
            $this->error('订单已退房！');
        }
        //加钱包日志
        $uid = $itemorder['uid'];
        $LcTips194 = Db::name('LcTips')->where(['id' => '194']);
            
        $pay = $itemorder['money'] + $itemorder['money'] * $itemorder['rate'] / 100;
        setNumber('LcUser', 'money', $pay, 1, "id = $uid");
        Db::name('LcInvest')->where(['id'=>$id])->data(['status' => 1])->update();
        //增加本金返还流水
            //$benjin = $itemorder['num'] * $itemorder['money'];
            addFinance($uid, $itemorder['money'], 1, 
                '《' . $itemorder['zh_cn'] . '》，'.$LcTips194->value("zh_cn"),
                '《' . $itemorder['zh_hk'] . '》，'.$LcTips194->value("zh_hk"),
                '《' . $itemorder['en_us'] . '》，'.$LcTips194->value("en_us"),
                '《' . $itemorder['th_th'] . '》，'.$LcTips194->value("th_th"),
                '《' . $itemorder['vi_vn'] . '》，'.$LcTips194->value("vi_vn"),
                '《' . $itemorder['ja_jp'] . '》，'.$LcTips194->value("ja_jp"),
                '《' . $itemorder['ko_kr'] . '》，'.$LcTips194->value("ko_kr"),
                '《' . $itemorder['ms_my'] . '》，'.$LcTips194->value("ms_my"),
                '《' . $itemorder['id_id'] . '》，'.$LcTips194->value("id_id"),
                "","",6
            );
            $LcTips182 = Db::name('LcTips')->where(['id' => '182']);
            addFinance($uid, $itemorder['money'] * $itemorder['rate'] / 100, 1, 
                '《' . $itemorder['zh_cn'] . '》，'.$LcTips182->value("zh_cn"),
                '《' . $itemorder['zh_hk'] . '》，'.$LcTips182->value("zh_hk"),
                '《' . $itemorder['en_us'] . '》，'.$LcTips182->value("en_us"),
                '《' . $itemorder['th_th'] . '》，'.$LcTips182->value("th_th"),
                '《' . $itemorder['vi_vn'] . '》，'.$LcTips182->value("vi_vn"),
                '《' . $itemorder['ja_jp'] . '》，'.$LcTips182->value("ja_jp"),
                '《' . $itemorder['ko_kr'] . '》，'.$LcTips182->value("ko_kr"),
                '《' . $itemorder['ms_my'] . '》，'.$LcTips182->value("ms_my"),
                '《' . $itemorder['id_id'] . '》，'.$LcTips182->value("id_id"),
                "","",11
            );
            //三级反佣（反房间本金，不反消费品本金和利润）
            setRechargeReward($uid, $itemorder['money'] * $itemorder['rate'] / 100);
            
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
        $this->profit = sprintf("%.2f",Db::name('LcInvest')->sum('pay'));
        $this->un_profit = sprintf("%.2f",Db::name('LcInvestOrder')->where("status = 0")->sum('pay'));
        //$this->un_profit = sprintf("%.2f",Db::name('LcInvestList')->where("status = 0 AND pay1 > 0")->sum('pay1'));
        foreach($data as &$vo){
            // $vo['shengyu'] = $vo['day'] - (Db::name('LcInvestOrder')->where('pid',$vo['id'])->where('type',0)->sum('num'));
            $vo['danjia'] = Db::name('LcItem')->where(['id'=>$vo['pid']])->value('num');
            $daifua = sprintf("%.2f",Db::name('LcInvestOrder')->where('uid',$vo['uid'])->where("type = 0 AND status = 2")->sum('zongjia'));
            $daifub = sprintf("%.2f",Db::name('LcInvestOrder')->where('uid',$vo['uid'])->where("type > 0 AND status = 0")->sum('zongjia'));
            // $vo['daifu'] = $daifua + $daifub;
            // $vo['xnpay'] = sprintf("%.2f",Db::name('LcInvestOrder')->where('pid',$vo['id'])->where("type > 0 AND status = 0")->sum('zongjia'));
            // $vo['fnpay'] = sprintf("%.2f",Db::name('LcInvestOrder')->where('pid',$vo['id'])->where("type = 0 AND status = 2")->sum('zongjia'));
        }
    }
}
