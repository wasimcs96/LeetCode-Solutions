class Solution {

    /**
     * @param Integer $num
     * @return Boolean
     */
    function checkPerfectNumber($num) {
        $result = 0; $k = 1;  

        if ($num <= 1) return false;
        
        while($k <= sqrt($num)){
            if($num % $k == 0) {
                $result += $k;
                if($num / $k !== $num && $k !== $num / $k ){
                    $result += (int)$num / $k;
                }
            }
            $k++;
        }
        return $result == $num ? true : false; 
    }
}