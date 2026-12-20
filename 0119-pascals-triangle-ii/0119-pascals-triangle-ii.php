class Solution {

    /**
     * @param Integer $rowIndex
     * @return Integer[]
     */
    function getRow($rowIndex) {
        return $this->NCR($rowIndex+1);
    }

    function NCR($n){
        $row = [];
        $val = 1;
        $row[0] = $val;
        for($k=1; $k<$n; $k++){ // nCk = nC(k-1) * (n-k+1) / k
            $val = $val * ($n - $k) / $k;
            $row[$k] = $val;
        }
        return $row;
    }
}