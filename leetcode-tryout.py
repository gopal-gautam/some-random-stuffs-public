class Solution:
    '''
    Given an m x n matrix, return true if the matrix is Toeplitz. Otherwise, return false.

    A matrix is Toeplitz if every diagonal from top-left to bottom-right has the same elements.
    Constraints:

    m == matrix.length
    n == matrix[i].length
    1 <= m, n <= 20
    0 <= matrix[i][j] <= 99
    '''
    def isToeplitzMatrix(self, matrix: List[List[int]]) -> bool:
        m = len(matrix)
        n = len(matrix[0])
        for i in range(1, m):
            for j in range(1, n):
                if matrix[i][j] != matrix[i-1][j-1]:
                    return False
        return True

    def twoSum(self, nums: List[int], target: int) -> List[int]:
        for i,n in enumerate(nums):
            try:
                j = nums[i+1:].index(target-n)
                if j != -1:
                    return [i, j]
            except:
                pass
        return []

    def romanToInt(self, s: str) -> int:
        vals = {"I":1, "V":5, "X":10, "L":50, "C":100, "D":500, "M":1000}
        s = s[::-1]
        Final = 0
        for i in s:
            if Final <= vals[i]:
                Final = Final + vals[i]
            else:
                Final = Final - vals[i]


    def isValid(s: str) -> bool:
        stack = []
        for c in s:
            if c == "(" or c == "{" or c == "[":
                stack.append(c)
            elif c == ")":
                if stack.pop() != "(": return False
            elif c == "}":
                if stack.pop() != "{": return False
            elif c == "]":
                if stack.pop() != "[": return False
        return len(stack) == 0

    def removeDuplicates(self, nums: List[int]) -> int:
        c = 0
        last = 0
        for n in nums:
            if n == last: continue
            nums[c] = n
            c = c + 1