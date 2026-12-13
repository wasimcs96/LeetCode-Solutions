class Solution {

    /**
     * @param Integer $n
     * @return String[]
     */
    function generateParenthesis($n) {
        $result = [];
        if($n == 0) return $result;
        $this->genrate($result, "", $n, $n);
        return $result;
    }
    function genrate(&$result, $str, $n, $m){
        if($n == 0 && $m == 0){
            $result[] = $str;
        }
        if($n > 0){
            $this->genrate($result, $str."(", $n-1, $m);
        }
        if($m > $n){
            $this->genrate($result, $str.")", $n, $m-1);
        }
        return $result;
    }
    
}