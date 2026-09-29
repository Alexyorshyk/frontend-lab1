#include <cmath>
#include <iomanip>
#include <iostream>
#include <utility>
using namespace std;
 
double f(double x) {
    return exp(2.0 - x) + x * atan(x)
           - 0.5 * log(1.0 + x * x);
}
 
pair<double, double> svenn(double x0, double delta0) {
    double f0 = f(x0);
    double xRight = x0 + delta0;
    double fRight = f(xRight);
    cout << x0 << " " << f0 << '\n';
    cout << xRight << " " << fRight << '\n';
 
    if (fRight >= f0) {
        double xLeft = x0 - delta0;
        double fLeft = f(xLeft);
        cout << xLeft << " " << fLeft << '\n';
        if (fLeft >= f0)
            return {xLeft, xRight};
    }
 
    double delta = (fRight < f0) ? delta0 : -delta0;
    double xPrev = x0;
    double xCurr = x0 + delta;
    double fCurr = f(xCurr);
    int k = 1;
 
    while (true) {
        double xNext = xCurr + pow(2.0, k) * delta;
        double fNext = f(xNext);
        if (fNext >= fCurr) {
            double a0 = min(xPrev, xNext);
            double b0 = max(xPrev, xNext);
            return {a0, b0};
        }
        xPrev = xCurr;
        xCurr = xNext;
        fCurr = fNext;
        ++k;
    }
}
 
int main() {
    auto interval = svenn(1.90, 1.00);
    cout << fixed << setprecision(2);
    cout << "[" << interval.first << "; "
         << interval.second << "]\n";
    return 0;
}