class Solution {

    /**
     * @param Integer[] $nums1
     * @param Integer $m
     * @param Integer[] $nums2
     * @param Integer $n
     * @return NULL
     */
    function merge(&$nums1, $m, $nums2, $n) {
        // for($j = $m;$j<$m+$n;$j++){
        //     //$nums1[$j] = array_shift($nums2);
        //     $nums1[$j] = $nums2[$j-$m];
        // }
        // sort($nums1);

        //optima Approch

        $index = $n+$m-1;
        $i = $m-1;
        $j = $n-1;

        while($j >= 0){
            if($i >= 0 && $nums1[$i] >= $nums2[$j]){
                $nums1[$index] = $nums1[$i];
                $index--;
                $i--;
            }else{
                $nums1[$index] = $nums2[$j];
                $index--;
                $j--;
            }
        }
    }
}