// import type { TreeNode } from 'util/types';
import type { FlatTreeNode, TreeNode } from '@/types';


export function flattenTree(graph: array<TreeNode>, level?: number): FlatTreeNode[]
{
    if (level === undefined) level = 0;

    let flattened: FlatTreeNode[] = [];

    for (const node of graph)
    {
        node.level = level;
        node.isBeingDragged = false; //TODO might not be the best place to do this
        flattened.push(node);

        // console.log(node.label);

        if (node.children && node.children.length > 0)
        {
            const flatChildren = flattenTree(node.children, level + 1);
            // console.log(flatChildren);
            // flattened.push(flatChildren);
            flattened = flattened.concat(flatChildren);
            node.children = null; //remove the children
        }

        // console.log(flattened);
    }

    return flattened;
}
