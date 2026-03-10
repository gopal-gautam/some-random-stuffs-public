class PerformanceMetric:
    def __init__(self, tp, fp, fn, tn):
        self.tp = tp
        self.fp = fp
        self.fn = fn
        self.tn = tn


    @property
    def accuracy(self):
        """
        It’s the ratio of the correctly labeled subjects to the whole pool of subjects.
        Accuracy is the most intuitive one.
        Accuracy answers the following question: How many students did we correctly label out of all the students?
        Accuracy = (TP+TN)/(TP+FP+FN+TN)
        numerator: all correctly labeled subject (All trues)
        denominator: all subjects
        """
        return (self.tp + self.tn) / (self.tp + self.fp + self.fn + self.tn)

    @property
    def precision(self):
        """
        Precision is the ratio of the correctly +ve labeled by our program to all +ve labeled.
        Precision answers the following: How many of those who we labeled as diabetic are actually diabetic?
        Precision = TP/(TP+FP)
        numerator: +ve labeled diabetic people.
        denominator: all +ve labeled by our program (whether they’re diabetic or not in reality).
        """
        return self.tp / (self.tp + self.fp)

    @property
    def recall(self):
        """
        Recall is the ratio of the correctly +ve labeled by our program to all who are diabetic in reality.
        Recall answers the following question: Of all the people who are diabetic, how many of those we correctly predict?
        Recall = TP/(TP+FN)
        numerator: +ve labeled diabetic people.
        denominator: all people who are diabetic (whether detected by our program or not)
        """
        return self.tp / (self.tp + self.fn)

    @property
    def sensitivity(self):
        """
        Same as recall
        """
        return self.recall()

    @property
    def specificity(self):
        """
        Specificity is the correctly -ve labeled by the program to all who are healthy in reality.
        Specifity answers the following question: Of all the people who are healthy, how many of those did we correctly predict?
        Specificity = TN/(TN+FP)
        numerator: -ve labeled healthy people.
        denominator: all people who are healthy in reality (whether +ve or -ve labeled)
        """
        return self.tn / (self.fp + self.tn)

    @property
    def fscore(self):
        """
        F1 Score considers both precision and recall.
        It is the harmonic mean(average) of the precision and recall.
        F1 Score is best if there is some sort of balance between precision (p) & recall (r) in the system. Oppositely F1 Score isn’t so high if one measure is improved at the expense of the other.
        For example, if P is 1 & R is 0, F1 score is 0.
        F1 Score = 2*(Recall * Precision) / (Recall + Precision)
        """
        return 2 * self.recall * self.precision / ( self.recall + self.precision )
