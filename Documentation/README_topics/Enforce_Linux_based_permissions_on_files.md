------------------------------------------------------------
Enforce Linux based permissions on files
------------------------------------------------------------

###### DV: @version 1.0.0_057_7e41dd1_2022-06-24_11:43:59

### Version: @tag 2.0.0.A

#### Author: [Joseph Pahl]

[Git] usually, while on a Linux system, will record the permission bits that have been set on a file.
However, there are times when [Git] will not record the permission bits on a file.

You can force [Git] to record the permission bits that you wish to be assigned to a file within the repository.

```bash
git update-index --chmod=+x ./ScriptFile.sh
```

`ScriptFile.sh` in the above example would be given an executable bit on either user or group.
Where the bit is assigned appears to be based on if you are the owner of the file and or if you are in the user group
that is attached to that file at the time of executing the `git update-index` command.

**Note:** This command must be executed in a Git Bash terminal if executed on a Windows system. 

[//]: # (http://stackoverflow.com/questions/4823468/store-comments-in-markdown-syntax)

[Quickpay Commerce Manager]: documents/Quickpay_commerce_manager.pdf

[Git]: <https://git-scm.com/>

[Becky Ford]: <huffmanb@vt.edu>
>